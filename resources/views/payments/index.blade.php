@extends('layouts.app')
@section('title', 'Payments')
@section('page_title', 'Payments')
@section('page_subtitle', 'All recorded payment transactions')

@section('content')

{{-- Summary --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
    <div class="card p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        </div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400">Total Payments</p>
            <p class="text-2xl font-extrabold text-slate-800">{{ number_format($totalCount, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="card card-mint p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-white/60 flex items-center justify-center text-brand-500 shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400">Amount Paid</p>
            <p class="text-2xl font-extrabold text-brand-600">{{ rupiah($totalAmount) }}</p>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="card p-6 mb-6">
    <form method="GET" action="{{ route('payments.index') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[220px]">
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Search</label>
            <div class="relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Payment ID, reference, invoice..." class="form-input pl-10">
            </div>
        </div>
        <div class="w-44">
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Method</label>
            <select name="method" class="form-input cursor-pointer">
                <option value="">All Methods</option>
                @foreach(['Cash','Transfer','Giro','Virtual Account'] as $m)
                    <option value="{{ $m }}" {{ request('method') == $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('payments.index') }}" class="btn-ghost">Reset</a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full data-table whitespace-nowrap">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left">Payment ID</th>
                    <th class="text-left">Invoice / Customer</th>
                    <th class="text-left">Date</th>
                    <th class="text-center">Method</th>
                    <th class="text-right">Amount</th>
                    <th class="text-left">Ref / Notes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($payments as $p)
                    @php
                        $methodStyle = match($p->method) {
                            'Cash'            => 'bg-brand-50 text-brand-700',
                            'Transfer'        => 'bg-blue-50 text-blue-700',
                            'Giro'            => 'bg-purple-50 text-purple-700',
                            'Virtual Account' => 'bg-indigo-50 text-indigo-700',
                            default           => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <tr>
                        <td>
                            <p class="font-mono font-extrabold text-slate-800">{{ $p->payment_code }}</p>
                        </td>
                        <td>
                            <p class="font-mono font-bold text-brand-600">{{ $p->invoice->invoice_no ?? '—' }}</p>
                            <p class="text-[12px] text-slate-400 font-semibold truncate max-w-[180px] mt-0.5">{{ $p->invoice->customer->name ?? '—' }}</p>
                        </td>
                        <td class="font-semibold text-slate-700">{{ $p->payment_date?->format('d M Y') ?? '—' }}</td>
                        <td class="text-center">
                            @if($p->method)
                                <span class="badge {{ $methodStyle }}">{{ $p->method }}</span>
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="text-right font-extrabold text-brand-600">{{ rupiah($p->amount_paid) }}</td>
                        <td>
                            @if($p->reference_no)
                                <span class="font-mono text-[11px] font-bold bg-slate-50 text-slate-600 px-2.5 py-1 rounded-lg inline-block mb-0.5">{{ $p->reference_no }}</span>
                            @endif
                            <p class="text-[12px] text-slate-400 truncate max-w-[180px]">{{ $p->notes ?? '—' }}</p>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-16">
                            <p class="text-[14px] font-semibold text-slate-400 mb-2">No payments found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $payments->links() }}</div>
@endsection
