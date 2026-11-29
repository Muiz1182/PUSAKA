<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PUSAKA') - Pusat Sistem Kendali Asesmen</title>
    <link rel="icon" type="image/png" href="{{ asset('images/pusaka-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-900 font-sans min-h-screen flex flex-col antialiased">
    <!-- Top Institutional Navbar (Midnight Slate + PUSAKA Brand Blue) -->
    <header class="bg-[#0B0F19] text-white border-b border-slate-800 sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo PUSAKA -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 p-1 flex items-center justify-center shadow-md shadow-blue-900/30 ring-1 ring-white/10 group-hover:scale-105 transition-transform duration-200">
                            <img src="{{ asset('images/pusaka-logo.png') }}" alt="PUSAKA Logo" class="w-full h-full object-contain filter drop-shadow">
                        </div>
                        <div>
                            <div class="font-extrabold text-base tracking-tight flex items-center space-x-2">
                                <span class="bg-gradient-to-r from-white via-slate-100 to-sky-200 bg-clip-text text-transparent">PUSAKA</span>
                                <span class="text-[10px] bg-blue-500/20 text-sky-300 font-bold px-2 py-0.5 rounded-full border border-sky-400/30 tracking-wide">
                                    Sistem Asesmen
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-400 font-medium">Pusat Sistem Kendali Asesmen</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Tabs Terstruktur Sesuai Alur Logika -->
                <nav class="hidden md:flex items-center space-x-1 text-xs font-semibold">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white font-bold ring-1 ring-slate-700' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Ringkasan
                    </a>
                    <a href="{{ route('students') }}" class="px-3.5 py-2 rounded-lg transition flex items-center space-x-1.5 {{ request()->routeIs('students*') ? 'bg-blue-600 text-white font-bold shadow-xs shadow-blue-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-300"></span>
                        <span>1. Data Murid (Utama)</span>
                    </a>
                    <a href="{{ route('rooms') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('rooms') ? 'bg-blue-600 text-white font-bold shadow-xs shadow-blue-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        2. Ruang & Denah Meja
                    </a>
                    <a href="{{ route('proctors') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('proctors') ? 'bg-blue-600 text-white font-bold shadow-xs shadow-blue-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        3. Jadwal & Pengawas
                    </a>
                    <a href="{{ route('settings') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('settings') ? 'bg-blue-600 text-white font-bold shadow-xs shadow-blue-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        4. Pengaturan & Kop
                    </a>
                </nav>

                <!-- Active Exam Status Pill -->
                <div class="hidden lg:flex items-center space-x-3 text-right">
                    <div class="border-l border-slate-800 pl-4">
                        <div class="text-[11px] font-bold text-slate-200 uppercase tracking-tight">ASAS Ganjil 2026/2027</div>
                        <div class="text-[10px] text-sky-400 font-semibold flex items-center justify-end space-x-1.5 mt-0.5">
                            <span class="w-2 h-2 rounded-full bg-sky-400 inline-block animate-pulse"></span>
                            <span>Kendali Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Subheader Notification Banners -->
    @if(session('success'))
        <div class="bg-blue-50/80 backdrop-blur-xs border-b border-blue-200 text-blue-950 px-4 py-3 shadow-xs">
            <div class="max-w-7xl mx-auto flex items-center justify-between text-xs font-medium">
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-blue-600 text-white font-bold text-[10px]">✓</span>
                    <span class="font-bold text-blue-900">Berhasil:</span>
                    <span class="text-slate-800">{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border-b border-rose-200 text-rose-950 px-4 py-3 shadow-xs">
            <div class="max-w-7xl mx-auto flex items-center justify-between text-xs font-medium">
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-rose-600 text-white font-bold text-[10px]">!</span>
                    <span class="font-bold text-rose-900">Perhatian:</span>
                    <span class="text-rose-800">{{ session('error') }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content Body -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Institutional Footer -->
    <footer class="bg-white border-t border-slate-200 py-5 mt-10 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-2.5">
                <img src="{{ asset('images/pusaka-logo.png') }}" alt="PUSAKA" class="w-5 h-5 object-contain">
                <span><strong>PUSAKA</strong> &bull; Pusat Sistem Kendali Asesmen Sekolah Indonesia</span>
            </div>
            <div class="text-slate-400 flex items-center space-x-3">
                <span>Dokumen Cetak Standar Presisi Fisik</span>
                <span>&bull;</span>
                <span>PostgreSQL Engine</span>
            </div>
        </div>
    </footer>
</body>
</html>
