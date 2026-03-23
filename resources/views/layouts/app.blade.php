<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — CPH AR Monitor</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script>
        // Mute Tailwind CDN warning for a cleaner presentation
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
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        sidebar: { DEFAULT: '#0C0F1D', light: '#141829', border: '#1E2340' },
                        accent: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857' },
                        surface: { DEFAULT: '#F8F9FC', card: '#FFFFFF', muted: '#F1F5F9' },
                    },
                }
            }
        }
    </script>
    <style>
        body { background: #F8F9FC; }
        
        /* Sidebar */
        .nav-item {
            position: relative;
            transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
        }
        .nav-item::before {
            content: '';
            position: absolute;
            left: 0; top: 4px; bottom: 4px;
            width: 3px;
            border-radius: 0 4px 4px 0;
            background: transparent;
            transition: background 0.25s;
        }
        .nav-item:hover { background: rgba(255,255,255,0.04); }
        .nav-item.active { background: rgba(16,185,129,0.08); color: #34D399; }
        .nav-item.active::before { background: #10B981; }
        
        /* Smooth page entrance */
        .page-enter { animation: pageEnter 0.35s ease-out; }
        @keyframes pageEnter {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Cards */
        .card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .card:hover {
            box-shadow: 0 8px 30px -12px rgba(0,0,0,0.08);
        }
        .card-interactive:hover { transform: translateY(-2px); }
        
        /* Table */
        .data-table th { 
            font-size: 10px; 
            letter-spacing: 0.08em; 
            text-transform: uppercase; 
            font-weight: 700; 
            color: #94A3B8;
            padding: 14px 20px;
        }
        .data-table td { padding: 16px 20px; }
        .data-table tbody tr { transition: background 0.15s; }
        .data-table tbody tr:hover { background: #F8FAFC; }
        
        /* Badge base */
        .badge {
            display: inline-flex;
            align-items: center;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.04em;
            padding: 3px 10px;
            border-radius: 6px;
        }
        
        /* Form controls */
        .form-input {
            width: 100%;
            padding: 10px 14px;
            background: #F8F9FC;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            font-size: 13px;
            color: #1E293B;
            transition: all 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
            background: #fff;
        }
        .form-input::placeholder { color: #94A3B8; }
        
        .btn-primary {
            background: #10B981;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all 0.2s;
            box-shadow: 0 2px 8px -2px rgba(16,185,129,0.4);
        }
        .btn-primary:hover { background: #059669; box-shadow: 0 4px 12px -2px rgba(16,185,129,0.5); }
        
        .btn-ghost {
            background: #fff;
            color: #64748B;
            font-weight: 600;
            font-size: 13px;
            padding: 10px 16px;
            border-radius: 10px;
            border: 1.5px solid #E2E8F0;
            transition: all 0.2s;
        }
        .btn-ghost:hover { background: #F8F9FC; color: #1E293B; border-color: #CBD5E1; }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    </style>
</head>
<body class="flex min-h-screen antialiased text-slate-700 selection:bg-accent-200 selection:text-accent-700">

    {{-- ═══ SIDEBAR ═══ --}}
    <!-- Backdrop for mobile -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden opacity-0 pointer-events-none transition-opacity duration-300 backdrop-blur-sm" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 w-[240px] bg-sidebar flex flex-col z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out shadow-2xl lg:shadow-none">
        
        {{-- Brand --}}
        <div class="px-5 pt-7 pb-5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-accent-500 flex items-center justify-center shadow-lg shadow-accent-500/30">
                    <span class="text-white font-black text-sm">C</span>
                </div>
                <div>
                    <h1 class="text-white font-extrabold text-[15px] tracking-tight leading-none">AR Monitor</h1>
                    <p class="text-slate-500 text-[10px] font-semibold tracking-widest uppercase mt-0.5">Catur Putraharmonis</p>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="mx-5 h-px bg-sidebar-border mb-2"></div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 mt-1 space-y-0.5">
            <p class="px-3 pt-3 pb-2 text-[9px] font-bold text-slate-600 uppercase tracking-[0.15em]">Main Menu</p>
            
            @php
                $nav = [
                    ['route' => 'dashboard',        'label' => 'Dashboard',       'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z'],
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
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium
                          {{ request()->routeIs($item['route']) ? 'active' : 'text-slate-400' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 opacity-70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach

            <p class="px-3 pt-5 pb-2 text-[9px] font-bold text-slate-600 uppercase tracking-[0.15em]">System</p>

            @foreach($nav2 as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium
                          {{ request()->routeIs($item['route']) ? 'active' : 'text-slate-400' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 opacity-70" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                    @if($item['route'] === 'exceptions.index' && $excCount > 0)
                        <span class="ml-auto min-w-[20px] h-5 flex items-center justify-center bg-red-500 text-white text-[10px] font-bold rounded-full px-1.5">{{ $excCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Footer --}}
        <div class="p-4 m-3 rounded-xl bg-sidebar-light border border-sidebar-border">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[12px] font-semibold text-slate-300 truncate">Finance Team</p>
                    <p class="text-[10px] text-slate-500 font-medium">{{ now()->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- ═══ MAIN ═══ --}}
    <div class="flex-1 flex flex-col lg:ml-[240px] min-w-0 transition-all duration-300">
        
        {{-- Top Bar --}}
        <header class="sticky top-0 z-30 bg-surface/80 backdrop-blur-xl border-b border-slate-200/60">
            <div class="flex items-center justify-between px-5 sm:px-8 h-16">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <h2 class="text-[18px] sm:text-[22px] font-extrabold text-slate-800 tracking-tight leading-none truncate pr-2">@yield('page_title', 'Dashboard')</h2>
                        <p class="text-[10px] sm:text-[11px] font-medium text-slate-400 mt-1 truncate">@yield('page_subtitle', 'CPH AR Monitoring System')</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    @if(\App\Models\Customer::count() == 0)
                        <a href="{{ route('import.index') }}" class="btn-primary flex items-center justify-center gap-2 text-xs px-3 sm:px-4 py-2 sm:py-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span class="hidden sm:inline">Upload Excel</span>
                        </a>
                    @endif
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mx-5 sm:mx-8 mt-5 px-4 py-3.5 rounded-xl bg-accent-50 border border-accent-200/60 flex items-center gap-3 page-enter">
                <div class="w-6 h-6 rounded-full bg-accent-100 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 text-accent-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="text-xs sm:text-sm font-semibold text-accent-800">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="mx-5 sm:mx-8 mt-5 px-4 py-3.5 rounded-xl bg-red-50 border border-red-200/60 flex items-center gap-3 page-enter">
                <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <p class="text-xs sm:text-sm font-semibold text-red-800">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Content --}}
        <main class="flex-1 p-5 sm:p-8 page-enter overflow-x-hidden">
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
