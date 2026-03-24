@extends('layouts.app')
@section('title', 'Import Data')
@section('page_title', 'Import Data')
@section('page_subtitle', 'Upload Excel file to populate your database')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
    
    {{-- Upload Form --}}
    <div class="xl:col-span-3">
        <div class="card p-8">
            <h3 class="text-[18px] font-extrabold text-slate-800 mb-1 tracking-tight">Upload Excel File</h3>
            <p class="text-[14px] text-slate-400 font-medium mb-6">Pilih file .xlsx yang berisi sheet CUSTOMER_MASTER, INVOICE, dan PAYMENT</p>

            {{-- Warning --}}
            <div class="card-peach rounded-2xl p-5 mb-6 flex gap-3 items-start border border-amber-200/40">
                <div class="w-8 h-8 rounded-xl bg-white/60 flex items-center justify-center text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01"/></svg>
                </div>
                <p class="text-[14px] font-medium text-amber-800">Import akan <strong>menghapus semua data lama</strong> dan menggantinya dengan data dari file Excel yang di-upload.</p>
            </div>

            <form method="POST" action="{{ route('import.store') }}" enctype="multipart/form-data">
                @csrf
                
                {{-- Drop zone --}}
                <label for="excel_file" class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer bg-slate-50/30 hover:border-brand-300 hover:bg-brand-50/20 transition-all duration-300 mb-5 group">
                    <div class="flex flex-col items-center gap-3">
                        <div class="w-16 h-16 rounded-2xl bg-white shadow-sm flex items-center justify-center group-hover:shadow-md group-hover:scale-105 transition-all duration-300 border border-slate-100">
                            <svg class="w-8 h-8 text-slate-300 group-hover:text-brand-500 transition-colors" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        </div>
                        <div class="text-center">
                            <p class="text-[14px] font-semibold text-slate-500"><span class="text-brand-600 font-bold">Klik untuk pilih file</span> atau drag & drop</p>
                            <p class="text-[12px] font-medium text-slate-400 mt-1">.xlsx atau .xls (max 10 MB)</p>
                        </div>
                    </div>
                    <input id="excel_file" type="file" name="excel_file" accept=".xlsx,.xls" required class="hidden" onchange="document.getElementById('fname').textContent = this.files[0]?.name || 'Belum ada file'">
                </label>
                
                <div class="flex items-center gap-2 px-4 py-3 bg-slate-50 rounded-xl border border-slate-100 text-[13px] text-slate-500 font-medium mb-5">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <span id="fname" class="truncate">Belum ada file</span>
                </div>

                @error('excel_file')
                    <p class="text-red-600 text-[12px] font-bold mb-3 bg-red-50 px-4 py-2 rounded-xl">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-primary w-full flex items-center justify-center gap-2 py-3.5 text-[15px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Jalankan Import
                </button>
            </form>
        </div>
        
        {{-- Import History --}}
        <div class="card p-8 mt-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-[16px] font-extrabold text-slate-800 tracking-tight">Import History</h3>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50 px-3 py-1.5 rounded-lg">Audit Trail</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="font-bold text-slate-400 text-[11px] uppercase tracking-wider py-3 pr-4">Time & File</th>
                            <th class="text-center font-bold text-slate-400 text-[11px] uppercase tracking-wider py-3 px-2">Duration</th>
                            <th class="text-right font-bold text-slate-400 text-[11px] uppercase tracking-wider py-3 px-2">Rows</th>
                            <th class="text-right font-bold text-slate-400 text-[11px] uppercase tracking-wider py-3 px-2">Exceptions</th>
                            <th class="text-center font-bold text-slate-400 text-[11px] uppercase tracking-wider py-3 pl-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-[13px]">
                        @forelse($importLogs as $log)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3.5 pr-4">
                                    <p class="font-bold text-slate-700">{{ $log->created_at->format('d M Y, H:i') }}</p>
                                    <p class="font-mono text-[11px] text-slate-400 mt-0.5 truncate max-w-[180px]">{{ $log->filename }}</p>
                                </td>
                                <td class="py-3.5 px-2 text-center text-slate-500 font-semibold">{{ $log->duration_seconds }}s</td>
                                <td class="py-3.5 px-2 text-right font-extrabold text-slate-700">{{ number_format($log->records_processed) }}</td>
                                <td class="py-3.5 px-2 text-right font-extrabold {{ $log->exceptions_found > 0 ? 'text-red-500' : 'text-slate-300' }}">{{ number_format($log->exceptions_found) }}</td>
                                <td class="py-3.5 pl-4 text-center">
                                    <span class="badge {{ $log->status_badge }}">{{ $log->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 text-[13px] font-medium">Belum ada riwayat aktivitas sistem.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Right side --}}
    <div class="xl:col-span-2 space-y-5">
        
        {{-- Pipeline steps --}}
        <div class="card p-7 bg-slate-800 text-white border-slate-700">
            <h3 class="text-[14px] font-bold mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                Pipeline Sequence
            </h3>
            <ol class="space-y-4 text-[13px] font-medium text-slate-400">
                @php $steps = [
                    ['n' => '1', 'title' => 'CUSTOMER_MASTER', 'desc' => 'Deduplicate & build index'],
                    ['n' => '2', 'title' => 'INVOICE', 'desc' => 'Validate FK, dates, amounts'],
                    ['n' => '3', 'title' => 'PAYMENT', 'desc' => 'Map to invoices, skip orphans'],
                    ['n' => '4', 'title' => 'RECALCULATE', 'desc' => 'Outstanding, aging, risk'],
                ]; @endphp
                @foreach($steps as $step)
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-slate-700 flex items-center justify-center text-brand-400 font-mono shrink-0 text-[11px] font-bold border border-slate-600">{{ $step['n'] }}</span>
                        <div>
                            <p class="font-bold text-slate-200 font-mono text-[12px]">{{ $step['title'] }}</p>
                            <p class="text-slate-500 text-[12px]">{{ $step['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- Current counts --}}
        @if($customerCount > 0 || $invoiceCount > 0 || $paymentCount > 0)
            <div class="card p-7">
                <h3 class="text-[14px] font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-brand-400 rounded-full"></span>
                    Current Data
                </h3>
                <div class="space-y-2">
                    @php $counts = [
                        ['label' => 'Customers', 'val' => $customerCount],
                        ['label' => 'Invoices', 'val' => $invoiceCount],
                        ['label' => 'Payments', 'val' => $paymentCount],
                    ]; @endphp
                    @foreach($counts as $ct)
                        <div class="flex justify-between items-center py-3 px-4 rounded-xl bg-slate-50">
                            <span class="text-[12px] font-bold text-slate-500 uppercase tracking-wider">{{ $ct['label'] }}</span>
                            <span class="text-[15px] font-extrabold text-slate-800 font-mono">{{ number_format($ct['val'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    @if($exceptionCount > 0)
                        <div class="flex justify-between items-center py-3 px-4 rounded-xl bg-red-50 mt-2">
                            <span class="text-[12px] font-bold text-red-500 uppercase tracking-wider">Exceptions</span>
                            <span class="text-[15px] font-extrabold text-red-500 font-mono">{{ number_format($exceptionCount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Danger Zone --}}
        @if($customerCount > 0 || $invoiceCount > 0 || $paymentCount > 0)
            <div class="card p-7 border-red-100 bg-red-50/20">
                <h3 class="text-[14px] font-extrabold text-red-600 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-8.58 14.85A1 1 0 002.56 20h18.88a1 1 0 00.85-1.29l-8.58-14.85a1 1 0 00-1.72 0z"/></svg>
                    Danger Zone
                </h3>
                <p class="text-[12px] font-medium text-slate-500 mb-4">Fitur ini akan mengosongkan seluruh data operasional untuk keperluan presentasi mulai dari nol (0).</p>
                <form action="{{ route('import.clear') }}" method="POST" onsubmit="return confirm('YAKIN INGIN MENGHAPUS SEMUA DATA KE NOL? INI DANGER ZONE TAPI COCOK UNTUK DISIAPKAN SEBELUM MENDEMOKAN APLIKASI!');">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 bg-white border-2 border-red-200 text-red-600 rounded-xl text-[13px] font-bold hover:bg-red-600 hover:text-white hover:border-red-600 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Kosongkan Sistem Sekarang
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
