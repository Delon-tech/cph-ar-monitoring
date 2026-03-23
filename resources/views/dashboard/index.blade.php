@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Overview of Accounts Receivable metrics')

@section('content')

{{-- ═══ KPI Cards ═══ --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    
    {{-- Total Outstanding --}}
    <div class="card card-interactive p-5 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-red-50 opacity-60"></div>
        <div class="relative">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Outstanding</span>
            </div>
            <p class="text-[22px] font-black text-slate-800 tracking-tight leading-none">{{ rupiah($totalOutstanding) }}</p>
        </div>
    </div>

    {{-- Overdue --}}
    <div class="card card-interactive p-5 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-amber-50 opacity-60"></div>
        <div class="relative">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Overdue</span>
            </div>
            <div class="flex items-baseline gap-1.5">
                <p class="text-[28px] font-black text-slate-800 tracking-tight leading-none">{{ $overdueCount }}</p>
                <span class="text-xs font-semibold text-slate-400">invoices</span>
            </div>
        </div>
    </div>

    {{-- Total Customers --}}
    <div class="card card-interactive p-5 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-accent-50 opacity-60"></div>
        <div class="relative">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg bg-accent-50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-accent-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9.12 0A4 4 0 0016 10a4 4 0 00-4-4 4 4 0 00-4 4 4 4 0 004 4"/></svg>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Customers</span>
            </div>
            <div class="flex items-baseline gap-1.5">
                <p class="text-[28px] font-black text-slate-800 tracking-tight leading-none">{{ $totalCustomers }}</p>
                <span class="text-xs font-semibold text-slate-400">active</span>
            </div>
        </div>
    </div>

    {{-- Exceptions --}}
    <div class="card card-interactive p-5 relative overflow-hidden">
        @if($exceptionCount > 0)
            <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-red-50 opacity-60"></div>
        @endif
        <div class="relative">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg {{ $exceptionCount > 0 ? 'bg-red-50' : 'bg-slate-50' }} flex items-center justify-center">
                    <svg class="w-4 h-4 {{ $exceptionCount > 0 ? 'text-red-500' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-8.58 14.85A1 1 0 002.56 20h18.88a1 1 0 00.85-1.29l-8.58-14.85a1 1 0 00-1.72 0z"/></svg>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Exceptions</span>
            </div>
            <div class="flex items-end justify-between">
                <div class="flex items-baseline gap-1.5">
                    <p class="text-[28px] font-black tracking-tight leading-none {{ $exceptionCount > 0 ? 'text-red-500' : 'text-slate-800' }}">{{ $exceptionCount }}</p>
                    <span class="text-xs font-semibold text-slate-400">issues</span>
                </div>
                @if($exceptionCount > 0)
                    <a href="{{ route('exceptions.index') }}" class="text-[11px] font-bold text-red-500 hover:text-red-600 flex items-center gap-0.5 transition-colors">
                        Review <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ═══ Aging & Risk ═══ --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-8">
    
    {{-- Aging Breakdown (3 col) --}}
    <div class="card p-6 lg:col-span-3">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-sm font-extrabold text-slate-800">Aging Breakdown</h3>
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50 px-2.5 py-1 rounded-md">By Outstanding</span>
        </div>
        
        @php
            $agingStyles = [
                'Current'    => ['bar' => 'bg-accent-400', 'text' => 'text-accent-600'],
                '1-30 Days'  => ['bar' => 'bg-amber-400',  'text' => 'text-amber-600'],
                '31-60 Days' => ['bar' => 'bg-orange-400', 'text' => 'text-orange-600'],
                '60+ Days'   => ['bar' => 'bg-red-400',    'text' => 'text-red-600'],
                'Unknown'    => ['bar' => 'bg-slate-300',  'text' => 'text-slate-500'],
            ];
        @endphp
        
        <div class="space-y-5">
            @foreach($agingBreakdown as $cat => $val)
                @php
                    $pct = $totalOutstanding > 0 ? round($val / $totalOutstanding * 100, 1) : 0;
                    $style = $agingStyles[$cat] ?? ['bar' => 'bg-slate-300', 'text' => 'text-slate-500'];
                @endphp
                <div>
                    <div class="flex justify-between items-baseline mb-1.5">
                        <span class="text-[13px] font-bold text-slate-700">{{ $cat }}</span>
                        <div class="flex items-baseline gap-2">
                            <span class="text-[13px] font-extrabold {{ $style['text'] }}">{{ rupiah($val) }}</span>
                            <span class="text-[10px] font-bold text-slate-400">{{ $pct }}%</span>
                        </div>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $style['bar'] }} transition-all duration-700 ease-out" style="width: {{ max($pct, 0.5) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Risk Distribution (2 col) --}}
    <div class="card p-6 lg:col-span-2">
        <h3 class="text-sm font-extrabold text-slate-800 mb-5">Risk Distribution</h3>
        
        @php
            $riskStyles = [
                'Low'    => ['bg' => 'bg-accent-50', 'border' => 'border-accent-200/60', 'dot' => 'bg-accent-400', 'text' => 'text-accent-700', 'num' => 'text-accent-600'],
                'Medium' => ['bg' => 'bg-amber-50',  'border' => 'border-amber-200/60',  'dot' => 'bg-amber-400',  'text' => 'text-amber-700',  'num' => 'text-amber-600'],
                'High'   => ['bg' => 'bg-red-50',    'border' => 'border-red-200/60',    'dot' => 'bg-red-400',    'text' => 'text-red-700',    'num' => 'text-red-600'],
            ];
            $totalRisk = max(1, array_sum($riskSummary));
        @endphp
        
        <div class="space-y-3">
            @foreach($riskSummary as $risk => $count)
                @php $rs = $riskStyles[$risk] ?? ['bg'=>'bg-slate-50','border'=>'border-slate-200','dot'=>'bg-slate-400','text'=>'text-slate-700','num'=>'text-slate-600']; @endphp
                <div class="{{ $rs['bg'] }} border {{ $rs['border'] }} rounded-xl p-4 flex items-center gap-4 transition-transform hover:-translate-y-0.5 duration-300">
                    <div class="w-3 h-3 rounded-full {{ $rs['dot'] }} shrink-0"></div>
                    <div class="flex-1">
                        <p class="text-xs font-bold {{ $rs['text'] }}">{{ $risk }} Risk</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-black {{ $rs['num'] }} leading-none">{{ $count }}</p>
                        <p class="text-[10px] font-bold text-slate-400 mt-0.5">{{ round($count / $totalRisk * 100) }}%</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ═══ Aging Count Chips ═══ --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    @php
        $agingCards = [
            'Current'    => ['bg' => 'bg-accent-50',  'border' => 'border-accent-200/40', 'num' => 'text-accent-600', 'label' => 'text-accent-800', 'sub' => 'Low Risk'],
            '1-30 Days'  => ['bg' => 'bg-amber-50',   'border' => 'border-amber-200/40',  'num' => 'text-amber-600',  'label' => 'text-amber-800',  'sub' => 'Medium'],
            '31-60 Days' => ['bg' => 'bg-orange-50',  'border' => 'border-orange-200/40', 'num' => 'text-orange-600', 'label' => 'text-orange-800', 'sub' => 'High'],
            '60+ Days'   => ['bg' => 'bg-red-50',     'border' => 'border-red-200/40',    'num' => 'text-red-500',    'label' => 'text-red-800',    'sub' => 'Critical'],
        ];
    @endphp
    @foreach($agingCards as $cat => $c)
        <div class="{{ $c['bg'] }} border {{ $c['border'] }} rounded-2xl p-5 text-center">
            <p class="text-[32px] font-black {{ $c['num'] }} leading-none mb-1">{{ $agingCount[$cat] ?? 0 }}</p>
            <p class="text-xs font-bold {{ $c['label'] }}">{{ $cat }}</p>
            <p class="text-[10px] font-semibold text-slate-400 mt-1">{{ $c['sub'] }}</p>
        </div>
    @endforeach
</div>

{{-- ═══ Top Customers & Critical Overdue ═══ --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    
    {{-- Top 10 Outstanding --}}
    <div class="card p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-sm font-extrabold text-slate-800">Top Outstanding</h3>
            <a href="{{ route('customers.index') }}" class="text-[11px] font-bold text-accent-600 hover:text-accent-700 transition-colors">View All →</a>
        </div>
        
        @if($topOutstanding->isEmpty())
            <div class="flex flex-col items-center justify-center py-12 rounded-xl bg-slate-50 border border-dashed border-slate-200">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-3 shadow-sm">
                    <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87"/></svg>
                </div>
                <p class="text-xs font-semibold text-slate-400 mb-2">No customers yet</p>
                <a href="{{ route('import.index') }}" class="text-xs font-bold text-accent-600 hover:text-accent-700">Import data →</a>
            </div>
        @else
            <div class="space-y-0.5">
                @foreach($topOutstanding as $i => $cust)
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors">
                        <span class="w-5 text-center text-[11px] font-black {{ $i < 3 ? 'text-accent-500' : 'text-slate-300' }}">{{ $i + 1 }}</span>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-500 font-extrabold text-xs shrink-0">
                            {{ strtoupper(substr($cust->name, 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px] font-bold text-slate-800 truncate">{{ $cust->name }}</p>
                            <p class="text-[11px] font-medium text-slate-400">{{ $cust->area ?? '—' }}</p>
                        </div>
                        <p class="text-[13px] font-extrabold text-red-500 shrink-0">{{ rupiah($cust->total_outstanding ?? 0) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Critical Overdue --}}
    <div class="card p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-sm font-extrabold text-slate-800">Critical Overdue</h3>
            <a href="{{ route('invoices.index', ['status' => 'Open']) }}" class="text-[11px] font-bold text-accent-600 hover:text-accent-700 transition-colors">Filter →</a>
        </div>
        
        @if($recentOverdue->isEmpty())
            <div class="flex flex-col items-center justify-center py-12 rounded-xl bg-slate-50 border border-dashed border-slate-200">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-3 shadow-sm">
                    <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <p class="text-xs font-semibold text-slate-400 mb-2">No overdue invoices</p>
                <a href="{{ route('import.index') }}" class="text-xs font-bold text-accent-600 hover:text-accent-700">Import data →</a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($recentOverdue as $inv)
                    <div class="flex items-center gap-4 p-4 rounded-xl bg-red-50/50 border border-red-100 hover:bg-red-50 transition-colors">
                        <div class="w-10 h-10 rounded-lg bg-white border border-red-100 flex items-center justify-center text-red-400 shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <p class="text-[13px] font-extrabold font-mono text-slate-800">{{ $inv->invoice_no }}</p>
                                <span class="badge {{ $inv->aging_badge }}">{{ $inv->aging_category }}</span>
                            </div>
                            <p class="text-[11px] font-semibold text-slate-500 truncate">{{ $inv->customer->name ?? '—' }}</p>
                        </div>
                        <p class="text-[14px] font-black text-red-500 shrink-0">{{ rupiah($inv->outstanding) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
