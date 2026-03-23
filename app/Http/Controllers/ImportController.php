<?php

namespace App\Http\Controllers;

use App\Imports\ArDataImport;
use App\Models\Customer;
use App\Models\ImportException;
use App\Models\ImportLog;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportController extends Controller
{
    public function index()
    {
        return view('import.index', [
            'customerCount'  => Customer::count(),
            'invoiceCount'   => Invoice::count(),
            'paymentCount'   => Payment::count(),
            'exceptionCount' => ImportException::count(),
            'importLogs'     => ImportLog::latest()->take(5)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls|max:20480',
        ]);

        $startTime = microtime(true);
        $file = $request->file('excel_file');
        $filename  = 'import_' . time() . '.' . $file->getClientOriginalExtension();
        $originalName = $file->getClientOriginalName();

        try {
            $path     = $file->storeAs('imports', $filename, 'local');
            $fullPath = storage_path('app/private/' . $path);

            if (!file_exists($fullPath)) {
                $fullPath = storage_path('app/' . $path);
            }

            $importer = new ArDataImport();
            $result   = $importer->import($fullPath);

            $duration = microtime(true) - $startTime;
            ImportLog::create([
                'filename'          => $originalName,
                'status'            => 'Success',
                'records_processed' => $result['customers'] + $result['invoices'] + $result['payments'],
                'exceptions_found'  => $result['exceptions'],
                'duration_seconds'  => round($duration, 2),
            ]);

            return redirect()->route('import.index')
                ->with('success', "Import berhasil! Customer: {$result['customers']} | Invoice: {$result['invoices']} | Payment: {$result['payments']} | Exceptions: {$result['exceptions']}");

        } catch (\Exception $e) {
            $duration = microtime(true) - $startTime;
            ImportLog::create([
                'filename'          => $originalName,
                'status'            => 'Failed',
                'records_processed' => 0,
                'exceptions_found'  => 0,
                'duration_seconds'  => round($duration, 2),
            ]);

            return redirect()->route('import.index')
                ->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    public function clearData()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Payment::truncate();
        Invoice::truncate();
        Customer::truncate();
        ImportException::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        ImportLog::create([
            'filename'          => 'SYSTEM_RESET_ALL_DATA',
            'status'            => 'Cleared',
            'records_processed' => 0,
            'exceptions_found'  => 0,
            'duration_seconds'  => 0,
        ]);

        return redirect()->route('import.index')
            ->with('success', 'Semua data operasional berhasil dikosongkan. Sistem siap menerima import baru.');
    }
}
