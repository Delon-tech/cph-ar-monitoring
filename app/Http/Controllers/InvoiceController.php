<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index()
    {
        $query = Invoice::with('customer');

        // Search
        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        // Filters
        if ($aging = request('aging'))           $query->where('aging_category', $aging);
        if ($risk = request('risk'))             $query->where('risk_level', $risk);
        if ($status = request('status'))         $query->where('status', $status);
        if ($branch = request('branch'))         $query->where('branch', $branch);
        if ($salesperson = request('salesperson')) $query->where('salesperson', $salesperson);

        $query->orderByDesc('outstanding');

        $invoices = $query->paginate(25)->withQueryString();

        // Summaries (respect filters)
        $filteredQuery = Invoice::query();
        if ($search = request('search')) {
            $filteredQuery->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }
        if ($aging = request('aging'))           $filteredQuery->where('aging_category', $aging);
        if ($risk = request('risk'))             $filteredQuery->where('risk_level', $risk);
        if ($status = request('status'))         $filteredQuery->where('status', $status);
        if ($branch = request('branch'))         $filteredQuery->where('branch', $branch);
        if ($salesperson = request('salesperson')) $filteredQuery->where('salesperson', $salesperson);

        $totalCount       = $filteredQuery->count();
        $totalAmount      = $filteredQuery->sum('amount');
        $totalOutstanding  = $filteredQuery->sum('outstanding');
        $totalPaid         = $totalAmount - $totalOutstanding;

        $branches     = Invoice::distinct()->whereNotNull('branch')->pluck('branch')->sort()->values();
        $salespersons = Invoice::distinct()->whereNotNull('salesperson')->pluck('salesperson')->sort()->values();

        return view('invoices.index', compact(
            'invoices', 'totalCount', 'totalAmount',
            'totalOutstanding', 'totalPaid',
            'branches', 'salespersons'
        ));
    }
}
