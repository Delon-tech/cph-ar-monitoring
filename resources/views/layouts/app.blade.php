<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — CPH AR Monitor</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        const originalWarn = console.warn;
        console.warn = function(...args) {
            if (args[0] && typeof args[0] === 'string' && args[0].includes('cdn.tailwindcss.com should not be used in production')) return;
            originalWarn.apply(console, args);
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 300: '#6EE7B7', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' },
                        surface: { DEFAULT: '#F7F8FA', card: '#FFFFFF', hover: '#F1F5F9' },
                    },
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        body { background: #F7F8FA; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        
        /* Sidebar */
        .sidebar-link {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 16px; border-radius: 12px;
            font-size: 14px; font-weight: 500; color: #64748B;
            transition: all 0.2s ease;
        }
        .sidebar-link:hover { background: #F1F5F9; color: #334155; }
        .sidebar-link.active { 
            background: #ECFDF5; color: #059669; font-weight: 700; 
        }
        .sidebar-link .icon { 
            width: 20px; height: 20px; opacity: 0.7; flex-shrink: 0;
        }
        .sidebar-link.active .icon { opacity: 1; }
        
        /* Page animation */
        .page-enter { animation: slideUp 0.4s ease-out; }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Cards */
        .card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #F0F1F3;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 4px 24px -8px rgba(0,0,0,0.06);
        }
        .card-lift:hover { transform: translateY(-3px); }
        
        /* Accent cards (colored backgrounds like reference) */
        .card-mint { background: #ECFDF5; border-color: #D1FAE5; }
        .card-peach { background: #FFF7ED; border-color: #FFEDD5; }
        .card-lavender { background: #F5F3FF; border-color: #EDE9FE; }
        .card-rose { background: #FFF1F2; border-color: #FFE4E6; }
        
        /* Tables */
        .data-table th { 
            font-size: 12px; font-weight: 600; color: #94A3B8;
            padding: 14px 20px; text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .data-table td { padding: 16px 20px; font-size: 14px; }
        .data-table tbody tr { transition: background 0.15s; }
        .data-table tbody tr:hover { background: #FAFBFC; }
        
        /* Badges */
        .badge {
            display: inline-flex; align-items: center;
            font-size: 12px; font-weight: 600;
            padding: 4px 12px; border-radius: 8px;
        }
        
        /* Form controls */
        .form-input {
            width: 100%; padding: 10px 14px;
            background: #F7F8FA; border: 1.5px solid #E8ECF0;
            border-radius: 12px; font-size: 14px;
            color: #1E293B; transition: all 0.2s;
        }
        .form-input:focus {
            outline: none; border-color: #10B981;
            box-shadow: 0 0 0 3px rgba(16,185,129,0.08);
            background: #fff;
        }
        .form-input::placeholder { color: #94A3B8; }
        
        /* Buttons */
        .btn-primary {
            background: #10B981; color: #fff;
            font-weight: 700; font-size: 14px;
            padding: 10px 24px; border-radius: 12px;
            transition: all 0.2s; cursor: pointer;
            border: none;
        }
        .btn-primary:hover { background: #059669; transform: translateY(-1px); box-shadow: 0 4px 12px -4px rgba(16,185,129,0.4); }
        
        .btn-ghost {
            background: #fff; color: #64748B;
            font-weight: 600; font-size: 14px;
            padding: 10px 20px; border-radius: 12px;
            border: 1.5px solid #E8ECF0;
            transition: all 0.2s; cursor: pointer;
        }
        .btn-ghost:hover { background: #F7F8FA; color: #334155; border-color: #CBD5E1; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
        
        /* Section label */
        .section-label {
            font-size: 11px; font-weight: 700; color: #94A3B8;
            text-transform: uppercase; letter-spacing: 0.12em;
            padding: 0 16px; margin-bottom: 8px;
        }
    </style>
</head>
<body class="flex min-h-screen antialiased text-slate-700">

    {{-- ═══ SIDEBAR BACKDROP (mobile) ═══ --}}
    <div id="sidebarBackdrop" class="fixed inset-0 bg-black/20 z-40 lg:hidden opacity-0 pointer-events-none transition-opacity duration-300 backdrop-blur-sm" onclick="toggleSidebar()"></div>

    {{-- ═══ SIDEBAR ═══ --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 w-[260px] bg-white flex flex-col z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out border-r border-slate-100">
        
        {{-- Brand --}}
        <div class="px-6 pt-8 pb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-brand-500 flex items-center justify-center shadow-md shadow-brand-500/20">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <div>
                    <h1 class="text-slate-800 font-extrabold text-[16px] tracking-tight leading-none">CPH AR</h1>
                    <p class="text-slate-400 text-[11px] font-semibold mt-0.5">Monitoring System</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 space-y-1">
            <p class="section-label mt-2">Menu</p>
            
            @php
                $nav = [
                    ['route' => 'dashboard',        'label' => 'Overview',        'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                    ['route' => 'customers.index',  'label' => 'Customers',       'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9.12 0A4 4 0 0016 10a4 4 0 00-4-4 4 4 0 00-4 4 4 4 0 004 4m0 0a4 4 0 013.12 1.13M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['route' => 'invoices.index',   'label' => 'Invoices',        'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['route' => 'payments.index',   'label' => 'Payments',        'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                ];
                $nav2 = [
                    ['route' => 'import.index',     'label' => 'Import Data',     'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
                    ['route' => 'exceptions.index', 'label' => 'Exceptions',      'icon' => 'M12 9v2m0 4h.01M10.29 3.86l-8.58 14.85A1 1 0 002.56 20h18.88a1 1 0 00.85-1.29l-8.58-14.85a1 1 0 00-1.72 0z'],
                ];
                $excCount = \App\Models\ImportException::count();
            @endphp

            @foreach($nav as $item)
                <a href="{{ route($item['route']) }}"
                   class="sidebar-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach

            <p class="section-label mt-6">System</p>

            @foreach($nav2 as $item)
                <a href="{{ route($item['route']) }}"
                   class="sidebar-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                    @if($item['route'] === 'exceptions.index' && $excCount > 0)
                        <span class="ml-auto min-w-[22px] h-[22px] flex items-center justify-center bg-red-500 text-white text-[11px] font-bold rounded-full px-1.5">{{ $excCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Footer --}}
        <div class="p-4 mx-4 mb-4 rounded-2xl bg-slate-50 border border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-50 flex items-center justify-center text-brand-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-bold text-slate-700 truncate">Finance Team</p>
                    <p class="text-[11px] text-slate-400 font-medium">{{ now()->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- ═══ MAIN ═══ --}}
    <div class="flex-1 flex flex-col lg:ml-[260px] min-w-0 transition-all duration-300">
        
        {{-- Top Bar --}}
        <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-slate-100/60">
            <div class="flex items-center justify-between px-6 sm:px-8 h-[68px]">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 rounded-xl text-slate-400 hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <h2 class="text-[20px] sm:text-[24px] font-extrabold text-slate-800 tracking-tight leading-none truncate">@yield('page_title', 'Dashboard')</h2>
                        <p class="text-[12px] font-medium text-slate-400 mt-1 truncate">@yield('page_subtitle', 'CPH AR Monitoring System')</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(\App\Models\Customer::count() == 0)
                        <a href="{{ route('import.index') }}" class="btn-primary flex items-center justify-center gap-2 text-[13px] px-4 py-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span class="hidden sm:inline">Upload Excel</span>
                        </a>
                    @endif
                    {{-- Notification bell --}}
                    <button class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($excCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                        @endif
                    </button>
                    {{-- Settings --}}
                    <button class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </button>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mx-6 sm:mx-8 mt-5 px-5 py-4 rounded-2xl bg-brand-50 border border-brand-200/50 flex items-center gap-3 page-enter">
                <div class="w-8 h-8 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="text-sm font-semibold text-brand-800">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="mx-6 sm:mx-8 mt-5 px-5 py-4 rounded-2xl bg-red-50 border border-red-200/50 flex items-center gap-3 page-enter">
                <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <p class="text-sm font-semibold text-red-800">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Content --}}
        <main class="flex-1 p-6 sm:p-8 page-enter overflow-x-hidden">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const isClosed = sidebar.classList.contains('-translate-x-full');
            
            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('opacity-0', 'pointer-events-none');
                backdrop.classList.add('opacity-100');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0', 'pointer-events-none');
            }
        }
    </script>
</body>
</html>
