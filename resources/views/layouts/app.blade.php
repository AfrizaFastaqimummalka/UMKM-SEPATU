<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — ShoeMaster POS</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        * { font-family: 'Inter', sans-serif; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #f59e0b; }

        /* Sidebar */
        .sidebar { background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); }
        .nav-item { transition: all 0.2s ease; }
        .nav-item:hover, .nav-item.active {
            background: rgba(245, 158, 11, 0.15);
            border-left: 3px solid #f59e0b;
            color: #f59e0b;
        }
        .nav-item.active .nav-icon, .nav-item:hover .nav-icon { color: #f59e0b; }

        /* Cards */
        .glass-card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.05);
        }

        /* Stats cards gradient */
        .stat-amber { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .stat-blue  { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
        .stat-green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .stat-red   { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

        /* Table */
        .table-dark th { background: #0f172a; color: #94a3b8; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; }
        .table-dark tbody tr { border-bottom: 1px solid rgba(255,255,255,0.05); transition: background 0.15s; }
        .table-dark tbody tr:hover { background: rgba(245,158,11,0.05); }

        /* Modal overlay */
        .modal-overlay {
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(4px);
        }

        /* Buttons */
        .btn-amber {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #000;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-amber:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(245,158,11,0.4); }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-danger:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(239,68,68,0.4); }

        /* Badge */
        .badge { padding: 2px 10px; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; }
        .badge-success { background: rgba(16,185,129,0.15); color: #10b981; }
        .badge-warning { background: rgba(245,158,11,0.15); color: #f59e0b; }
        .badge-danger  { background: rgba(239,68,68,0.15); color: #ef4444; }
        .badge-info    { background: rgba(59,130,246,0.15); color: #3b82f6; }

        /* Input dark */
        .input-dark {
            background: #0f172a;
            border: 1px solid #334155;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            transition: border-color 0.2s;
            width: 100%;
        }
        .input-dark:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,0.1); }
        .input-dark::placeholder { color: #475569; }

        /* Label */
        .form-label { display: block; font-size: 0.75rem; font-weight: 600; color: #94a3b8; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em; }

        /* Product card */
        .product-card { transition: all 0.2s; cursor: pointer; }
        .product-card:hover { transform: translateY(-3px); border-color: rgba(245,158,11,0.4) !important; }

        /* POS cart */
        .cart-item { border-bottom: 1px solid rgba(255,255,255,0.05); }

        /* Animate */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.3s ease; }

        /* Logo shimmer */
        .logo-text { background: linear-gradient(90deg, #f59e0b, #fbbf24, #f59e0b); background-size: 200%; -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation: shimmer 3s linear infinite; }
        @keyframes shimmer { 0% { background-position: 0% } 100% { background-position: 200% } }
    </style>
</head>
<body class="bg-slate-900 text-slate-200 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="sidebar w-64 min-h-screen flex flex-col fixed left-0 top-0 z-30 shadow-2xl">
        <!-- Logo -->
        <div class="p-6 border-b border-slate-700/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.5 8.5h-1V7a3 3 0 00-3-3H8a3 3 0 00-3 3v1.5H3.5A1.5 1.5 0 002 10v2a1.5 1.5 0 001.5 1.5H5v1a3 3 0 003 3h8a3 3 0 003-3v-1h1.5A1.5 1.5 0 0022 12v-2a1.5 1.5 0 00-1.5-1.5z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg logo-text">ShoeMaster</h1>
                    <p class="text-xs text-slate-500">Point of Sale</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="nav-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                    <rect x="3" y="3" width="7" height="7" rx="1" fill="currentColor" opacity="0.3"/>
                </svg>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="text-xs text-slate-600 font-semibold uppercase tracking-widest px-4">Master Data</p>
            </div>

            <a href="{{ route('kategori.index') }}"
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <svg class="nav-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <span class="font-medium text-sm">Kategori</span>
            </a>

            <a href="{{ route('supplier.index') }}"
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <svg class="nav-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span class="font-medium text-sm">Supplier</span>
            </a>

            <a href="{{ route('produk.index') }}"
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                <svg class="nav-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span class="font-medium text-sm">Produk</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="text-xs text-slate-600 font-semibold uppercase tracking-widest px-4">Transaksi</p>
            </div>

            <a href="{{ route('kasir.index') }}"
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
                <svg class="nav-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span class="font-medium text-sm">Kasir / POS</span>
                <span class="ml-auto bg-amber-500 text-black text-xs font-bold px-2 py-0.5 rounded-full">NEW</span>
            </a>

            <a href="{{ route('transaksi.index') }}"
               class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                <svg class="nav-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                <span class="font-medium text-sm">Riwayat Transaksi</span>
            </a>
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-slate-700/50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center font-bold text-black text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-200 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-red-400 transition-colors" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="ml-64 flex-1 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header class="sticky top-0 z-20 bg-slate-900/90 backdrop-blur-sm border-b border-slate-800 px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-lg text-slate-100">{{ $title ?? 'Dashboard' }}</h2>
                <p class="text-xs text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="flex items-center gap-4">
                <!-- Quick action: Kasir -->
                @if(!request()->routeIs('kasir.*'))
                <a href="{{ route('kasir.index') }}" class="btn-amber px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Transaksi Baru
                </a>
                @endif
                <div class="text-right">
                    <p class="text-xs font-semibold text-slate-300">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">Kasir</p>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2 fade-in" x-data x-init="setTimeout(() => $el.remove(), 4000)">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-center gap-2 fade-in" x-data x-init="setTimeout(() => $el.remove(), 5000)">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

        <footer class="px-6 py-4 border-t border-slate-800 text-center text-xs text-slate-600">
            &copy; {{ date('Y') }} ShoeMaster POS — Sistem Kasir Toko Sepatu
        </footer>
    </div>

    @stack('modals')
    @stack('scripts')
    @livewireScripts

    <script>
        // Auto-dismiss flash messages
        document.addEventListener('livewire:init', () => {
            Livewire.on('transaction-success', (event) => {
                const id = event.id || (Array.isArray(event) ? event[0].id : null);
                if (id) {
                    window.open(`/transaksi/${id}/struk`, '_blank', 'width=400,height=600');
                }
            });
        });
    </script>
</body>
</html>
