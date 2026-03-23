<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $query = Customer::query()
            ->withSum('invoices as total_outstanding', 'outstanding')
            ->withCount('invoices');

        // Search
        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('customer_code', 'like', "%{$search}%")
                  ->orWhere('area', 'like', "%{$search}%");
            });
        }

        // Filter: status
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        // Filter: customer_type
        if ($type = request('type')) {
            $query->where('customer_type', $type);
        }

        $query->orderByDesc('total_outstanding');

        $customers = $query->paginate(20)->withQueryString();

        $totalOutstanding = Customer::withSum('invoices as total_outstanding', 'outstanding')
            ->get()->sum('total_outstanding');

        $totalCount = Customer::count();

        return view('customers.index', compact('customers', 'totalOutstanding', 'totalCount'));
    }
}
