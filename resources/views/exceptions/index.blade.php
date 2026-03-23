@extends('layouts.app')
@section('title', 'Data Exceptions')
@section('page_title', 'Data Exceptions')
@section('page_subtitle', 'Records that could not be imported cleanly')

@section('content')

{{-- Alert Banner --}}
<div class="bg-red-50 border border-red-200/60 rounded-2xl p-5 mb-6 flex gap-4 items-start">
    <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center text-red-500 shrink-0 mt-0.5">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-8.58 14.85A1 1 0 002.56 20h18.88a1 1 0 00.85-1.29l-8.58-14.85a1 1 0 00-1.72 0z"/></svg>
    </div>
    <div>
        <h3 class="text-[15px] font-extrabold text-red-900 mb-0.5">Attention Required</h3>
        <p class="text-[13px] text-red-700/80 font-medium">{{ number_format($totalCount, 0, ',', '.') }} record bermasalah ditemukan saat proses import dan membutuhkan peninjauan.</p>
    </div>
</div>

{{-- Sheet summary chips --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    @php
        $sheetColors = [
            'CUSTOMER_MASTER' => ['bg-blue-50', 'border-blue-200/50', 'text-blue-600', 'text-blue-800'],
            'INVOICE'         => ['bg-orange-50', 'border-orange-200/50', 'text-orange-600', 'text-orange-800'],
            'PAYMENT'         => ['bg-purple-50', 'border-purple-200/50', 'text-purple-600', 'text-purple-800'],
        ];
    @endphp
    @foreach($sheetCounts as $sheet => $count)
        @php $sc = $sheetColors[$sheet] ?? ['bg-slate-50', 'border-slate-200/50', 'text-slate-600', 'text-slate-800']; @endphp
        <div class="{{ $sc[0] }} border {{ $sc[1] }} rounded-2xl p-5 text-center">
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] {{ $sc[3] }} opacity-60 mb-1">{{ str_replace('_', ' ', $sheet) }}</p>
            <p class="text-3xl font-black {{ $sc[2] }}">{{ $count }}</p>
        </div>
    @endforeach
</div>

{{-- Filter --}}
<div class="card p-5 mb-6">
    <form method="GET" action="{{ route('exceptions.index') }}" class="flex flex-wrap items-end gap-4">
        <div class="w-44">
            <label class="block text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400 mb-1.5">Sheet</label>
            <select name="sheet" class="form-input cursor-pointer">
                <option value="">All Sheets</option>
                @foreach($sheets as $s)
                    <option value="{{ $s }}" {{ request('sheet') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400 mb-1.5">Error Type</label>
            <select name="type" class="form-input cursor-pointer">
                <option value="">All Types</option>
                @foreach($types as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ str_replace('_', ' ', $t) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('exceptions.index') }}" class="btn-ghost">Reset</a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full data-table">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left w-12">#</th>
                    <th class="text-left">Source</th>
                    <th class="text-left">Record ID</th>
                    <th class="text-left">Error Type</th>
                    <th class="text-left">Detail</th>
                    <th class="text-left">Raw Data</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-[13px]">
                @php
                    $sheetBadge = [
                        'CUSTOMER_MASTER' => 'bg-blue-50 text-blue-700',
                        'INVOICE'         => 'bg-orange-50 text-orange-700',
                        'PAYMENT'         => 'bg-purple-50 text-purple-700',
                    ];
                @endphp
                @forelse($exceptions as $i => $ex)
                    <tr>
                        <td class="text-slate-400 font-bold text-xs">{{ $exceptions->firstItem() + $i }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge {{ $sheetBadge[$ex->source_sheet] ?? 'bg-slate-100 text-slate-600' }}">{{ $ex->source_sheet }}</span>
                            <span class="block text-[10px] font-bold text-slate-400 mt-1 ml-0.5">Row {{ $ex->source_row }}</span>
                        </td>
                        <td>
                            @if($ex->record_id)
                                <span class="font-mono text-[11px] font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded">{{ $ex->record_id }}</span>
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $ex->error_type_badge }}">{{ str_replace('_', ' ', $ex->error_type) }}</span>
                        </td>
                        <td class="max-w-[280px]">
                            <p class="text-[13px] font-medium text-slate-700 truncate">{{ $ex->error_detail }}</p>
                        </td>
                        <td class="max-w-[220px]">
                            <div class="font-mono text-[10px] text-emerald-400 bg-slate-900 px-3 py-2 rounded-lg overflow-x-auto whitespace-nowrap">
                                {{ \Illuminate\Support\Str::limit($ex->raw_data, 60) }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-16">
                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-accent-50 mb-3">
                                <svg class="w-7 h-7 text-accent-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-sm font-bold text-slate-700">All Good!</p>
                            <p class="text-xs font-medium text-slate-400">Semua data berhasil diimport tanpa masalah.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $exceptions->links() }}</div>
@endsection
