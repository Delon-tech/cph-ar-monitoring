<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $query = Payment::with('invoice.customer');

        // Search
        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('payment_code', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%")
                  ->orWhereHas('invoice', fn($i) => $i->where('invoice_no', 'like', "%{$search}%"));
            });
        }

        // Filter: method
        if ($method = request('method')) {
            $query->where('method', $method);
        }

        $query->orderByDesc('payment_date');

        $payments = $query->paginate(25)->withQueryString();

        $totalCount  = Payment::count();
        $totalAmount = Payment::sum('amount_paid');

        return view('payments.index', compact('payments', 'totalCount', 'totalAmount'));
    }
}
