<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ImportException;
use App\Models\Invoice;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOutstanding = Invoice::sum('outstanding');

        $overdueCount = Invoice::whereIn('aging_category', ['1-30 Days', '31-60 Days', '60+ Days'])->count();

        $totalInvoices  = Invoice::count();
        $totalCustomers = Customer::count();
        $totalPayments  = Payment::count();

        // Aging breakdown
        $categories = ['Current', '1-30 Days', '31-60 Days', '60+ Days', 'Unknown'];
        $agingBreakdown = [];
        $agingCount     = [];
        foreach ($categories as $cat) {
            $agingBreakdown[$cat] = Invoice::where('aging_category', $cat)->sum('outstanding');
            $agingCount[$cat]     = Invoice::where('aging_category', $cat)->count();
        }

        // Risk summary
        $riskSummary = [];
        foreach (['Low', 'Medium', 'High'] as $risk) {
            $riskSummary[$risk] = Invoice::where('risk_level', $risk)->count();
        }

        // Top 10 outstanding customers
        $topOutstanding = Customer::withSum('invoices as total_outstanding', 'outstanding')
            ->having('total_outstanding', '>', 0)
            ->orderByDesc('total_outstanding')
            ->limit(10)
            ->get();

        // Recent overdue invoices
        $recentOverdue = Invoice::with('customer')
            ->where('aging_category', '!=', 'Current')
            ->where('outstanding', '>', 0)
            ->orderByDesc('outstanding')
            ->limit(5)
            ->get();

        $exceptionCount = ImportException::count();

        return view('dashboard.index', compact(
            'totalOutstanding', 'overdueCount', 'totalInvoices',
            'totalCustomers', 'totalPayments', 'agingBreakdown',
            'agingCount', 'riskSummary', 'topOutstanding',
            'recentOverdue', 'exceptionCount'
        ));
    }
}
