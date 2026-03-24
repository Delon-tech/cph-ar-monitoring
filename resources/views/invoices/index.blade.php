@extends('layouts.app')
@section('title', 'Invoices')
@section('page_title', 'Invoices')
@section('page_subtitle', 'Track all invoices, aging, and risk levels')

@section('content')

{{-- Summary --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @php
        $stats = [
            ['label' => 'Total Invoices', 'value' => number_format($totalCount, 0, ',', '.'), 'card' => '', 'icon' => 'text-slate-400'],
            ['label' => 'Total Amount',   'value' => rupiah($totalAmount), 'card' => 'card-lavender', 'icon' => 'text-violet-400'],
            ['label' => 'Outstanding',    'value' => rupiah($totalOutstanding), 'card' => 'card-rose', 'icon' => 'text-red-400'],
            ['label' => 'Total Paid',     'value' => rupiah($totalPaid), 'card' => 'card-mint', 'icon' => 'text-brand-400'],
        ];
    @endphp
    @foreach($stats as $s)
        <div class="card {{ $s['card'] }} p-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-white/60 {{ $s['icon'] }} flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400">{{ $s['label'] }}</p>
                <p class="text-[16px] font-extrabold text-slate-800 truncate">{{ $s['value'] }}</p>
            </div>
        </div>
    @endforeach
</div>

{{-- Filter --}}
<div class="card p-6 mb-6">
    <form method="GET" action="{{ route('invoices.index') }}" class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-8 gap-3 items-end">
        <div class="col-span-2">
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Search</label>
            <div class="relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Invoice no, customer..." class="form-input pl-10">
            </div>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Aging</label>
            <select name="aging" class="form-input cursor-pointer">
                <option value="">All</option>
                @foreach(['Current','1-30 Days','31-60 Days','60+ Days','Unknown'] as $a)
                    <option value="{{ $a }}" {{ request('aging') == $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Risk</label>
            <select name="risk" class="form-input cursor-pointer">
                <option value="">All</option>
                @foreach(['Low','Medium','High'] as $r)
                    <option value="{{ $r }}" {{ request('risk') == $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Status</label>
            <select name="status" class="form-input cursor-pointer">
                <option value="">All</option>
                @foreach(['Open','Partially Paid','Paid'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Sales</label>
            <select name="salesperson" class="form-input cursor-pointer">
                <option value="">All</option>
                @foreach($salespersons as $sp)
                    <option value="{{ $sp }}" {{ request('salesperson') == $sp ? 'selected' : '' }}>{{ $sp }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('invoices.index') }}" class="btn-ghost">Reset</a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full data-table whitespace-nowrap">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left">Invoice</th>
                    <th class="text-left">Customer / Sales</th>
                    <th class="text-left">Dates</th>
                    <th class="text-right">Amount</th>
                    <th class="text-right">Outstanding</th>
                    <th class="text-center">Aging</th>
                    <th class="text-center">Risk</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($invoices as $inv)
                    <tr>
                        <td>
                            <p class="font-mono font-extrabold text-slate-800">{{ $inv->invoice_no }}</p>
                            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mt-0.5">{{ $inv->invoice_type ?? 'Standard' }}</p>
                        </td>
                        <td>
                            <p class="font-bold text-slate-700 truncate max-w-[180px]">{{ $inv->customer->name ?? '—' }}</p>
                            <p class="text-[12px] text-slate-400 font-semibold mt-0.5">{{ $inv->salesperson ?? '—' }} @if($inv->branch)· {{ $inv->branch }}@endif</p>
                        </td>
                        <td>
                            <p class="text-[12px] text-slate-500"><span class="text-slate-400">Inv:</span> {{ $inv->invoice_date?->format('d M Y') ?? '—' }}</p>
                            <p class="text-[12px] font-bold text-slate-700 mt-0.5"><span class="text-slate-400">Due:</span> {{ $inv->due_date?->format('d M Y') ?? '—' }}</p>
                        </td>
                        <td class="text-right">
                            <p class="font-bold text-slate-700">{{ rupiah($inv->amount) }}</p>
                            @php $paid = $inv->amount - $inv->outstanding; @endphp
                            @if($paid > 0)
                                <p class="text-[11px] font-bold text-brand-500 mt-0.5">Paid {{ rupiah($paid) }}</p>
                            @endif
                        </td>
                        <td class="text-right font-extrabold {{ $inv->outstanding > 0 ? 'text-red-500' : 'text-brand-500' }}">
                            {{ rupiah($inv->outstanding) }}
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $inv->aging_badge }}">{{ $inv->aging_category ?? '—' }}</span>
                        </td>
                        <td class="text-center">
                            @php
                                $riskBg = match($inv->risk_level) {
                                    'Low' => 'bg-brand-50 text-brand-700',
                                    'Medium' => 'bg-amber-50 text-amber-700',
                                    'High' => 'bg-red-50 text-red-700',
                                    default => 'bg-slate-100 text-slate-500',
                                };
                            @endphp
                            <span class="badge {{ $riskBg }}">{{ $inv->risk_level ?? '—' }}</span>
                        </td>
                        <td class="text-center">
                            @php
                                $statusBg = match($inv->status) {
                                    'Paid' => 'bg-brand-500 text-white',
                                    'Partially Paid' => 'bg-amber-400 text-white',
                                    'Open' => 'bg-white text-slate-600 border border-slate-200',
                                    default => 'bg-slate-100 text-slate-500',
                                };
                            @endphp
                            <span class="badge {{ $statusBg }}">
                                @if($inv->status == 'Paid')✓ @endif{{ $inv->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-16">
                            <p class="text-[14px] font-semibold text-slate-400 mb-2">No invoices found</p>
                            <a href="{{ route('import.index') }}" class="text-[12px] font-bold text-brand-600 hover:text-brand-700">Import data →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $invoices->links() }}</div>
@endsection
