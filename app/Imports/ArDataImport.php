<?php

namespace App\Imports;

use App\Models\Customer;
use App\Models\ImportException;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ArDataImport
{
    private int $customerCount   = 0;
    private int $invoiceCount    = 0;
    private int $paymentCount    = 0;
    private int $exceptionCount  = 0;

    /* ============================================================
     *  PUBLIC — main entry point
     * ============================================================ */
    public function import(string $filePath): array
    {
        // 1. Truncate all tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        ImportException::truncate();
        Payment::truncate();
        Invoice::truncate();
        Customer::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // 2. Load spreadsheet
        $spreadsheet = IOFactory::load($filePath);

        // 3. Import each sheet
        $this->importCustomers($spreadsheet->getSheetByName('CUSTOMER_MASTER'));
        $this->importInvoices($spreadsheet->getSheetByName('INVOICE'));
        $this->importPayments($spreadsheet->getSheetByName('PAYMENT'));

        // 4. Recalculate all invoices
        $this->recalculateAllInvoices();

        return [
            'customers'  => $this->customerCount,
            'invoices'   => $this->invoiceCount,
            'payments'   => $this->paymentCount,
            'exceptions' => $this->exceptionCount,
        ];
    }

    /* ============================================================
     *  PRIVATE — Import Customers
     * ============================================================ */
    private function importCustomers($sheet): void
    {
        if (!$sheet) return;

        $highestRow = $sheet->getHighestRow();
        $seenCodes  = [];

        for ($row = 2; $row <= $highestRow; $row++) {
            $code = trim((string) $sheet->getCell("A{$row}")->getValue());
            $name = trim((string) $sheet->getCell("B{$row}")->getValue());

            // Skip empty rows
            if (empty($code) && empty($name)) continue;

            // Duplicate check
            if (!empty($code) && isset($seenCodes[$code])) {
                $this->log('CUSTOMER_MASTER', $row, $code,
                    json_encode(['code' => $code, 'name' => $name]),
                    'DUPLICATE_CUSTOMER_CODE',
                    "Customer code {$code} sudah ada sebelumnya. Record ini dilewati.");
                continue;
            }
            if (!empty($code)) $seenCodes[$code] = true;

            $status = trim((string) $sheet->getCell("H{$row}")->getValue());
            if (!in_array($status, ['Active', 'Inactive'])) {
                $status = 'Active';
            }

            $creditLimit = $sheet->getCell("G{$row}")->getValue();

            Customer::create([
                'customer_code' => $code ?: null,
                'name'          => $name,
                'pic_name'      => trim((string) $sheet->getCell("C{$row}")->getValue()) ?: null,
                'whatsapp'      => trim((string) $sheet->getCell("D{$row}")->getValue()) ?: null,
                'area'          => trim((string) $sheet->getCell("E{$row}")->getValue()) ?: null,
                'customer_type' => trim((string) $sheet->getCell("F{$row}")->getValue()) ?: null,
                'credit_limit'  => is_numeric($creditLimit) ? (int) $creditLimit : 0,
                'status'        => $status,
            ]);

            $this->customerCount++;
        }
    }

    /* ============================================================
     *  PRIVATE — Import Invoices
     * ============================================================ */
    private function importInvoices($sheet): void
    {
        if (!$sheet) return;

        $highestRow = $sheet->getHighestRow();
        $seenNos    = [];

        for ($row = 2; $row <= $highestRow; $row++) {
            $invoiceNo = trim((string) $sheet->getCell("A{$row}")->getValue());

            // Skip empty invoice_no
            if (empty($invoiceNo)) continue;

            // Duplicate check
            if (isset($seenNos[$invoiceNo])) {
                $seenNos[$invoiceNo]++;
                $this->log('INVOICE', $row, $invoiceNo,
                    json_encode($this->getRowData($sheet, $row, 'I')),
                    'DUPLICATE_INV_NO',
                    "INV {$invoiceNo} muncul {$seenNos[$invoiceNo]} kali. Record ini dilewati.");
                continue;
            }
            $seenNos[$invoiceNo] = 1;

            // Read raw values
            $rawCustomerId  = trim((string) $sheet->getCell("B{$row}")->getValue());
            $rawInvDate     = $sheet->getCell("C{$row}")->getValue();
            $rawDueDate     = $sheet->getCell("D{$row}")->getValue();
            $rawAmount      = $sheet->getCell("E{$row}")->getValue();
            $invoiceType    = trim((string) $sheet->getCell("F{$row}")->getValue()) ?: null;
            $salesperson    = trim((string) $sheet->getCell("G{$row}")->getValue()) ?: null;
            $branch         = trim((string) $sheet->getCell("H{$row}")->getValue()) ?: null;
            $rawStatus      = trim((string) $sheet->getCell("I{$row}")->getValue());

            $skipRow    = false;
            $customerId = null;

            // --- Validate customer ---
            if (empty($rawCustomerId)) {
                $this->log('INVOICE', $row, $invoiceNo,
                    json_encode(['invoice_no' => $invoiceNo]),
                    'CUSTOMER_NULL',
                    "Customer ID kosong pada invoice {$invoiceNo}.");
            } else {
                $customer = Customer::where('customer_code', $rawCustomerId)->first();
                if (!$customer) {
                    $this->log('INVOICE', $row, $invoiceNo,
                        json_encode(['invoice_no' => $invoiceNo, 'customer_id' => $rawCustomerId]),
                        'CUSTOMER_NOT_FOUND',
                        "Customer {$rawCustomerId} tidak ditemukan di master data.");
                } else {
                    $customerId = $customer->id;
                }
            }

            // --- Validate invoice_date ---
            $invoiceDate = $this->parseDate($rawInvDate);
            if ($invoiceDate === null && !empty($rawInvDate) && $rawInvDate !== null) {
                $this->log('INVOICE', $row, $invoiceNo,
                    json_encode(['invoice_no' => $invoiceNo, 'invoice_date' => (string)$rawInvDate]),
                    'INVALID_DATE',
                    "Tanggal invoice tidak valid: '{$rawInvDate}' pada {$invoiceNo}.");
            }

            // --- Validate due_date ---
            $dueDate = null;
            if (empty($rawDueDate) || $rawDueDate === null) {
                $this->log('INVOICE', $row, $invoiceNo,
                    json_encode(['invoice_no' => $invoiceNo]),
                    'DUE_DATE_NULL',
                    "Due date kosong pada invoice {$invoiceNo}.");
            } else {
                $dueDate = $this->parseDate($rawDueDate);
                if ($dueDate === null) {
                    $this->log('INVOICE', $row, $invoiceNo,
                        json_encode(['invoice_no' => $invoiceNo, 'due_date' => (string)$rawDueDate]),
                        'INVALID_DATE',
                        "Due date tidak valid: '{$rawDueDate}' pada {$invoiceNo}.");
                }
            }

            // --- Check due_date < invoice_date ---
            if ($invoiceDate && $dueDate) {
                if (Carbon::parse($dueDate)->lt(Carbon::parse($invoiceDate))) {
                    $this->log('INVOICE', $row, $invoiceNo,
                        json_encode(['invoice_no' => $invoiceNo, 'invoice_date' => $invoiceDate, 'due_date' => $dueDate]),
                        'DUE_BEFORE_INV',
                        "Due date ({$dueDate}) sebelum invoice date ({$invoiceDate}) pada {$invoiceNo}.");
                }
            }

            // --- Validate amount ---
            $amount = 0;
            if ($rawAmount === null || $rawAmount === '' || !is_numeric($rawAmount)) {
                $this->log('INVOICE', $row, $invoiceNo,
                    json_encode(['invoice_no' => $invoiceNo, 'amount' => (string)$rawAmount]),
                    'AMOUNT_NULL',
                    "Amount tidak valid atau kosong pada invoice {$invoiceNo}.");
            } else {
                $amount = (int) $rawAmount;
                if ($amount < 0) {
                    $this->log('INVOICE', $row, $invoiceNo,
                        json_encode(['invoice_no' => $invoiceNo, 'amount' => $amount]),
                        'AMOUNT_NEGATIVE',
                        "Amount negatif ({$amount}) pada invoice {$invoiceNo}. Record dilewati.");
                    $skipRow = true;
                } elseif ($amount == 0) {
                    $this->log('INVOICE', $row, $invoiceNo,
                        json_encode(['invoice_no' => $invoiceNo, 'amount' => 0]),
                        'AMOUNT_ZERO',
                        "Amount nol pada invoice {$invoiceNo}.");
                }
            }

            // Skip row for critical errors
            if ($skipRow) continue;

            // --- Status normalization ---
            $validStatuses = ['Open', 'Partially Paid', 'Paid'];
            if (!in_array($rawStatus, $validStatuses)) {
                if (!empty($rawStatus)) {
                    $this->log('INVOICE', $row, $invoiceNo,
                        json_encode(['invoice_no' => $invoiceNo, 'status' => $rawStatus]),
                        'STATUS_NONSTANDARD',
                        "Status '{$rawStatus}' bukan standar. Diubah ke 'Open'.");
                }
                $rawStatus = 'Open';
            }

            Invoice::create([
                'invoice_no'     => $invoiceNo,
                'customer_id'    => $customerId,
                'invoice_date'   => $invoiceDate,
                'due_date'       => $dueDate,
                'amount'         => $amount,
                'invoice_type'   => $invoiceType,
                'salesperson'    => $salesperson,
                'branch'         => $branch,
                'status'         => $rawStatus,
                'outstanding'    => $amount,
                'aging_category' => null,
                'risk_level'     => null,
            ]);

            $this->invoiceCount++;
        }
    }

    /* ============================================================
     *  PRIVATE — Import Payments
     * ============================================================ */
    private function importPayments($sheet): void
    {
        if (!$sheet) return;

        $highestRow = $sheet->getHighestRow();
        $seenIds    = [];

        for ($row = 2; $row <= $highestRow; $row++) {
            $paymentCode = trim((string) $sheet->getCell("A{$row}")->getValue());

            // Skip empty
            if (empty($paymentCode)) continue;

            // Duplicate check
            if (isset($seenIds[$paymentCode])) {
                $seenIds[$paymentCode]++;
                $this->log('PAYMENT', $row, $paymentCode,
                    json_encode($this->getRowData($sheet, $row, 'G')),
                    'DUPLICATE_PAY_ID',
                    "Payment {$paymentCode} muncul {$seenIds[$paymentCode]} kali. Record ini dilewati.");
                continue;
            }
            $seenIds[$paymentCode] = 1;

            // Read values
            $rawInvoiceNo   = trim((string) $sheet->getCell("B{$row}")->getValue());
            $rawPayDate     = $sheet->getCell("C{$row}")->getValue();
            $rawAmountPaid  = $sheet->getCell("D{$row}")->getValue();
            $rawMethod      = trim((string) $sheet->getCell("E{$row}")->getValue());
            $referenceNo    = trim((string) $sheet->getCell("F{$row}")->getValue()) ?: null;
            $notes          = trim((string) $sheet->getCell("G{$row}")->getValue()) ?: null;

            // --- Validate invoice_no ---
            if (empty($rawInvoiceNo)) {
                $this->log('PAYMENT', $row, $paymentCode,
                    json_encode(['payment_code' => $paymentCode]),
                    'INV_NULL',
                    "Invoice No kosong pada payment {$paymentCode}.");
                continue;
            }

            $invoice = Invoice::where('invoice_no', $rawInvoiceNo)->first();
            if (!$invoice) {
                $this->log('PAYMENT', $row, $paymentCode,
                    json_encode(['payment_code' => $paymentCode, 'invoice_no' => $rawInvoiceNo]),
                    'ORPHAN_PAYMENT',
                    "Invoice {$rawInvoiceNo} tidak ditemukan untuk payment {$paymentCode}.");
                continue;
            }

            // --- Validate payment_date ---
            $paymentDate = $this->parseDate($rawPayDate);
            if ($paymentDate === null && !empty($rawPayDate)) {
                $this->log('PAYMENT', $row, $paymentCode,
                    json_encode(['payment_code' => $paymentCode, 'payment_date' => (string)$rawPayDate]),
                    'INVALID_DATE',
                    "Tanggal payment tidak valid: '{$rawPayDate}' pada {$paymentCode}.");
                continue;
            }

            // --- Validate amount_paid ---
            if ($rawAmountPaid === null || $rawAmountPaid === '' || !is_numeric($rawAmountPaid)) {
                $this->log('PAYMENT', $row, $paymentCode,
                    json_encode(['payment_code' => $paymentCode, 'amount_paid' => (string)$rawAmountPaid]),
                    'AMOUNT_NULL',
                    "Jumlah bayar tidak valid pada payment {$paymentCode}.");
                continue;
            }

            $amountPaid = (int) $rawAmountPaid;
            if ($amountPaid < 0) {
                $this->log('PAYMENT', $row, $paymentCode,
                    json_encode(['payment_code' => $paymentCode, 'amount_paid' => $amountPaid]),
                    'AMOUNT_NEGATIVE',
                    "Jumlah bayar negatif ({$amountPaid}) pada payment {$paymentCode}.");
                continue;
            }
            if ($amountPaid == 0) {
                $this->log('PAYMENT', $row, $paymentCode,
                    json_encode(['payment_code' => $paymentCode, 'amount_paid' => 0]),
                    'AMOUNT_ZERO',
                    "Jumlah bayar nol pada payment {$paymentCode}.");
                continue;
            }

            // --- Method normalization ---
            $validMethods = ['Cash', 'Transfer', 'Giro', 'Virtual Account'];
            $method = in_array($rawMethod, $validMethods) ? $rawMethod : null;

            Payment::create([
                'payment_code' => $paymentCode,
                'invoice_id'   => $invoice->id,
                'payment_date' => $paymentDate,
                'amount_paid'  => $amountPaid,
                'method'       => $method,
                'reference_no' => $referenceNo,
                'notes'        => $notes,
            ]);

            $this->paymentCount++;
        }
    }

    /* ============================================================
     *  PRIVATE — Parse Excel date
     * ============================================================ */
    private function parseDate($value): ?string
    {
        if ($value === null || $value === '' || $value === 'INVALID_DATE') {
            return null;
        }

        // Numeric Excel serial date
        if (is_numeric($value)) {
            try {
                $dt = ExcelDate::excelToDateTimeObject((float) $value);
                return $dt->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        // String date
        $value = str_replace('/', '-', trim((string) $value));

        $formats = ['Y-m-d', 'd-m-Y', 'm-d-Y'];
        foreach ($formats as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $value);
                if ($dt && $dt->format($fmt) === $value) {
                    return $dt->format('Y-m-d');
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        // Fallback with Carbon::parse
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /* ============================================================
     *  PRIVATE — Log exception
     * ============================================================ */
    private function log(string $sheet, int $row, ?string $recordId, ?string $rawData, string $type, string $detail): void
    {
        ImportException::create([
            'source_sheet' => $sheet,
            'source_row'   => $row,
            'record_id'    => $recordId,
            'raw_data'     => $rawData,
            'error_type'   => $type,
            'error_detail' => $detail,
        ]);
        $this->exceptionCount++;
    }

    /* ============================================================
     *  PRIVATE — Recalculate all invoices
     * ============================================================ */
    private function recalculateAllInvoices(): void
    {
        Invoice::all()->each(fn(Invoice $inv) => $inv->recalculate());
    }

    /* ============================================================
     *  PRIVATE — Get row data as array for logging
     * ============================================================ */
    private function getRowData($sheet, int $row, string $lastCol): array
    {
        $data = [];
        $cols = range('A', $lastCol);
        foreach ($cols as $col) {
            $data[$col] = (string) $sheet->getCell("{$col}{$row}")->getValue();
        }
        return $data;
    }
}
