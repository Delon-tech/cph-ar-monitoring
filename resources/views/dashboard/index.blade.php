@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Overview')
@section('page_subtitle', 'Accounts Receivable at a glance')

@section('content')

{{-- ═══ Greeting & KPI Cards ═══ --}}
<div class="mb-8">
    <h3 class="text-[15px] font-bold text-slate-500 mb-5">Financial Summary</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        
        {{-- Total Outstanding --}}
        <div class="card card-lift card-rose p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-2xl bg-white/60 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[11px] font-bold text-red-400 bg-white/60 px-2.5 py-1 rounded-lg">Outstanding</span>
            </div>
            <p class="text-[24px] font-extrabold text-slate-800 tracking-tight leading-none">{{ rupiah($totalOutstanding) }}</p>
            <p class="text-[12px] font-medium text-slate-400 mt-1">Total belum dibayar</p>
        </div>

        {{-- Overdue --}}
        <div class="card card-lift card-peach p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-2xl bg-white/60 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[11px] font-bold text-amber-500 bg-white/60 px-2.5 py-1 rounded-lg">Overdue</span>
            </div>
            <div class="flex items-baseline gap-2">
                <p class="text-[32px] font-extrabold text-slate-800 tracking-tight leading-none">{{ $overdueCount }}</p>
                <span class="text-[13px] font-semibold text-slate-400">invoices</span>
            </div>
        </div>

        {{-- Total Customers --}}
        <div class="card card-lift card-mint p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-2xl bg-white/60 flex items-center justify-center">
                    <svg class="w-5 h-5 text-brand-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9.12 0A4 4 0 0016 10a4 4 0 00-4-4 4 4 0 00-4 4 4 4 0 004 4"/></svg>
                </div>
                <span class="text-[11px] font-bold text-brand-500 bg-white/60 px-2.5 py-1 rounded-lg">Customers</span>
            </div>
            <div class="flex items-baseline gap-2">
                <p class="text-[32px] font-extrabold text-slate-800 tracking-tight leading-none">{{ $totalCustomers }}</p>
                <span class="text-[13px] font-semibold text-slate-400">active</span>
            </div>
        </div>

        {{-- Exceptions --}}
        <div class="card card-lift {{ $exceptionCount > 0 ? 'card-rose' : '' }} p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-2xl {{ $exceptionCount > 0 ? 'bg-white/60' : 'bg-slate-50' }} flex items-center justify-center">
                    <svg class="w-5 h-5 {{ $exceptionCount > 0 ? 'text-red-400' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-8.58 14.85A1 1 0 002.56 20h18.88a1 1 0 00.85-1.29l-8.58-14.85a1 1 0 00-1.72 0z"/></svg>
                </div>
                @if($exceptionCount > 0)
                    <a href="{{ route('exceptions.index') }}" class="text-[11px] font-bold text-red-500 hover:text-red-600 flex items-center gap-0.5 transition-colors">
                        Review <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="text-[11px] font-bold text-slate-300 bg-slate-50 px-2.5 py-1 rounded-lg">Exceptions</span>
                @endif
            </div>
            <div class="flex items-baseline gap-2">
                <p class="text-[32px] font-extrabold tracking-tight leading-none {{ $exceptionCount > 0 ? 'text-red-500' : 'text-slate-800' }}">{{ $exceptionCount }}</p>
                <span class="text-[13px] font-semibold text-slate-400">issues</span>
            </div>
        </div>
    </div>
</div>

{{-- ═══ Aging & Risk ═══ --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-8">
    
    {{-- Aging Breakdown (3 col) --}}
    <div class="card p-7 lg:col-span-3">
        <div class="flex items-center justify-between mb-7">
            <h3 class="text-[16px] font-extrabold text-slate-800">Aging Breakdown</h3>
            <span class="text-[11px] font-bold text-slate-400 bg-slate-50 px-3 py-1.5 rounded-lg">By Outstanding</span>
        </div>
        
        @php
            $agingStyles = [
                'Current'    => ['bar' => 'bg-brand-400',  'text' => 'text-brand-600'],
                '1-30 Days'  => ['bar' => 'bg-amber-400',  'text' => 'text-amber-600'],
                '31-60 Days' => ['bar' => 'bg-orange-400', 'text' => 'text-orange-600'],
                '60+ Days'   => ['bar' => 'bg-red-400',    'text' => 'text-red-500'],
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
                    <div class="flex justify-between items-baseline mb-2">
                        <span class="text-[14px] font-bold text-slate-700">{{ $cat }}</span>
                        <div class="flex items-baseline gap-2">
                            <span class="text-[14px] font-extrabold {{ $style['text'] }}">{{ rupiah($val) }}</span>
                            <span class="text-[11px] font-bold text-slate-400 bg-slate-50 px-2 py-0.5 rounded-md">{{ $pct }}%</span>
                        </div>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $style['bar'] }} transition-all duration-700 ease-out" style="width: {{ max($pct, 0.5) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Risk Distribution (2 col) --}}
    <div class="card p-7 lg:col-span-2">
        <h3 class="text-[16px] font-extrabold text-slate-800 mb-6">Risk Distribution</h3>
        
        @php
            $riskStyles = [
                'Low'    => ['card' => 'card-mint',    'dot' => 'bg-brand-400', 'text' => 'text-brand-700', 'num' => 'text-brand-600'],
                'Medium' => ['card' => 'card-peach',   'dot' => 'bg-amber-400', 'text' => 'text-amber-700', 'num' => 'text-amber-600'],
                'High'   => ['card' => 'card-rose',    'dot' => 'bg-red-400',   'text' => 'text-red-700',   'num' => 'text-red-500'],
            ];
            $totalRisk = max(1, array_sum($riskSummary));
        @endphp
        
        <div class="space-y-3">
            @foreach($riskSummary as $risk => $count)
                @php $rs = $riskStyles[$risk] ?? ['card'=>'','dot'=>'bg-slate-400','text'=>'text-slate-700','num'=>'text-slate-600']; @endphp
                <div class="rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:-translate-y-0.5 {{ $rs['card'] }} border border-transparent">
                    <div class="w-3.5 h-3.5 rounded-full {{ $rs['dot'] }} shrink-0"></div>
                    <div class="flex-1">
                        <p class="text-[13px] font-bold {{ $rs['text'] }}">{{ $risk }} Risk</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-extrabold {{ $rs['num'] }} leading-none">{{ $count }}</p>
                        <p class="text-[11px] font-bold text-slate-400 mt-1">{{ round($count / $totalRisk * 100) }}%</p>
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
            'Current'    => ['card' => 'card-mint',    'num' => 'text-brand-600', 'label' => 'text-brand-800', 'sub' => 'Low Risk'],
            '1-30 Days'  => ['card' => 'card-peach',   'num' => 'text-amber-600', 'label' => 'text-amber-800', 'sub' => 'Medium'],
            '31-60 Days' => ['card' => 'card-lavender','num' => 'text-orange-500','label' => 'text-orange-800','sub' => 'High'],
            '60+ Days'   => ['card' => 'card-rose',    'num' => 'text-red-500',   'label' => 'text-red-800',   'sub' => 'Critical'],
        ];
    @endphp
    @foreach($agingCards as $cat => $c)
        <div class="{{ $c['card'] }} rounded-2xl p-6 text-center border border-transparent hover:-translate-y-1 transition-transform duration-300">
            <p class="text-[36px] font-extrabold {{ $c['num'] }} leading-none mb-1">{{ $agingCount[$cat] ?? 0 }}</p>
            <p class="text-[13px] font-bold {{ $c['label'] }}">{{ $cat }}</p>
            <p class="text-[11px] font-semibold text-slate-400 mt-1">{{ $c['sub'] }}</p>
        </div>
    @endforeach
</div>

{{-- ═══ Top Customers & Critical Overdue ═══ --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    
    {{-- Top 10 Outstanding --}}
    <div class="card p-7">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-[16px] font-extrabold text-slate-800">Top Outstanding</h3>
            <a href="{{ route('customers.index') }}" class="text-[12px] font-bold text-brand-600 hover:text-brand-700 transition-colors flex items-center gap-1">
                View All 
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        
        @if($topOutstanding->isEmpty())
            <div class="flex flex-col items-center justify-center py-14 rounded-2xl bg-slate-50/50 border border-dashed border-slate-200">
                <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mb-3 shadow-sm">
                    <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87"/></svg>
                </div>
                <p class="text-[13px] font-semibold text-slate-400 mb-2">No customers yet</p>
                <a href="{{ route('import.index') }}" class="text-[12px] font-bold text-brand-600 hover:text-brand-700">Import data →</a>
            </div>
        @else
            <div class="space-y-1">
                @foreach($topOutstanding as $i => $cust)
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors">
                        <span class="w-6 text-center text-[12px] font-extrabold {{ $i < 3 ? 'text-brand-500' : 'text-slate-300' }}">{{ $i + 1 }}</span>
                        <div class="w-10 h-10 rounded-2xl {{ $i < 3 ? 'bg-brand-50 text-brand-600' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center font-extrabold text-[13px] shrink-0">
                            {{ strtoupper(substr($cust->name, 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[14px] font-bold text-slate-800 truncate">{{ $cust->name }}</p>
                            <p class="text-[12px] font-medium text-slate-400">{{ $cust->area ?? '—' }}</p>
                        </div>
                        <p class="text-[14px] font-extrabold text-red-500 shrink-0">{{ rupiah($cust->total_outstanding ?? 0) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Critical Overdue --}}
    <div class="card p-7">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-[16px] font-extrabold text-slate-800">Critical Overdue</h3>
            <a href="{{ route('invoices.index', ['status' => 'Open']) }}" class="text-[12px] font-bold text-brand-600 hover:text-brand-700 transition-colors flex items-center gap-1">
                Filter
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        
        @if($recentOverdue->isEmpty())
            <div class="flex flex-col items-center justify-center py-14 rounded-2xl bg-slate-50/50 border border-dashed border-slate-200">
                <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mb-3 shadow-sm">
                    <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <p class="text-[13px] font-semibold text-slate-400 mb-2">No overdue invoices</p>
                <a href="{{ route('import.index') }}" class="text-[12px] font-bold text-brand-600 hover:text-brand-700">Import data →</a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($recentOverdue as $inv)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-red-50/40 border border-red-100/60 hover:bg-red-50 transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-white border border-red-100 flex items-center justify-center text-red-400 shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <p class="text-[14px] font-extrabold font-mono text-slate-800">{{ $inv->invoice_no }}</p>
                                <span class="badge {{ $inv->aging_badge }}">{{ $inv->aging_category }}</span>
                            </div>
                            <p class="text-[12px] font-semibold text-slate-400 truncate">{{ $inv->customer->name ?? '—' }}</p>
                        </div>
                        <p class="text-[15px] font-extrabold text-red-500 shrink-0">{{ rupiah($inv->outstanding) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
