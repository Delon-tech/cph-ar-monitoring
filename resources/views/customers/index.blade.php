@extends('layouts.app')
@section('title', 'Customers')
@section('page_title', 'Customers')
@section('page_subtitle', 'Manage and monitor customer accounts')

@section('content')

{{-- Summary --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <div class="card card-mint p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-white/60 flex items-center justify-center text-brand-500 shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9.12 0A4 4 0 0016 10a4 4 0 00-4-4 4 4 0 00-4 4 4 4 0 004 4"/></svg>
        </div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400">Total Customers</p>
            <p class="text-2xl font-extrabold text-slate-800">{{ number_format($totalCount, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="card card-rose p-6 flex items-center gap-4 md:col-span-2">
        <div class="w-12 h-12 rounded-2xl bg-white/60 flex items-center justify-center text-red-400 shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400">Total Outstanding</p>
            <p class="text-2xl font-extrabold text-red-500">{{ rupiah($totalOutstanding) }}</p>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="card p-6 mb-6">
    <form method="GET" action="{{ route('customers.index') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[220px]">
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Search</label>
            <div class="relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, code, area..." class="form-input pl-10">
            </div>
        </div>
        <div class="w-40">
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Status</label>
            <select name="status" class="form-input cursor-pointer">
                <option value="">All</option>
                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="w-40">
            <label class="block text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-2">Type</label>
            <select name="type" class="form-input cursor-pointer">
                <option value="">All</option>
                @foreach(['Corporate','Distributor','Retail B2B','Project'] as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('customers.index') }}" class="btn-ghost">Reset</a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full data-table whitespace-nowrap">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left">Company</th>
                    <th class="text-left">Location / Type</th>
                    <th class="text-left">Contact</th>
                    <th class="text-right">Credit Limit</th>
                    <th class="text-center">Invoices</th>
                    <th class="text-right">Outstanding</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($customers as $c)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-brand-50 flex items-center justify-center text-brand-600 font-extrabold text-[13px] shrink-0">
                                    {{ strtoupper(substr($c->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $c->name }}</p>
                                    <p class="text-[12px] font-mono font-semibold text-slate-400">{{ $c->customer_code }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="font-semibold text-slate-600">{{ $c->area ?? '—' }}</p>
                            @if($c->customer_type)
                                <span class="badge bg-slate-50 text-slate-600 mt-1">{{ $c->customer_type }}</span>
                            @endif
                        </td>
                        <td>
                            <p class="font-bold text-slate-700">{{ $c->pic_name ?? '—' }}</p>
                            <p class="text-[12px] text-slate-400">{{ $c->whatsapp ?? '—' }}</p>
                        </td>
                        <td class="text-right font-semibold text-slate-500">{{ rupiah($c->credit_limit) }}</td>
                        <td class="text-center">
                            @if($c->invoices_count > 0)
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-brand-50 text-brand-600 font-bold text-[13px]">{{ $c->invoices_count }}</span>
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="text-right font-extrabold {{ ($c->total_outstanding ?? 0) > 0 ? 'text-red-500' : 'text-brand-500' }}">
                            {{ ($c->total_outstanding ?? 0) > 0 ? rupiah($c->total_outstanding) : '—' }}
                        </td>
                        <td class="text-center">
                            @if($c->status === 'Active')
                                <span class="badge bg-brand-50 text-brand-700">● Active</span>
                            @else
                                <span class="badge bg-slate-50 text-slate-500">Inactive</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-16">
                            <p class="text-[14px] font-semibold text-slate-400">No customers found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $customers->links() }}</div>
@endsection
