@extends('layouts.app')

@section('title', 'Ringkasan Administrasi Ujian')

@section('content')
<div class="space-y-6">
    <!-- Top Hero Banner: Institution & Current Assessment (Brand PUSAKA Style) -->
    <div class="bg-gradient-to-r from-[#0B0F19] via-[#0F172A] to-[#1E293B] rounded-2xl p-6 text-white border border-slate-800 shadow-md relative overflow-hidden">
        <!-- Subtle Decorative Ambient Light based on Logo Colors -->
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-32 -bottom-16 w-48 h-48 bg-sky-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="flex items-start sm:items-center space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-800 p-2 flex items-center justify-center shrink-0 ring-1 ring-white/20 shadow-lg shadow-blue-900/40">
                    <img src="{{ asset('images/pusaka-logo.png') }}" alt="PUSAKA" class="w-full h-full object-contain filter drop-shadow">
                </div>
                <div>
                    <div class="inline-flex items-center space-x-2 text-[10px] font-bold text-sky-300 uppercase tracking-wider bg-blue-950/70 px-2.5 py-0.5 rounded-full border border-sky-400/30 mb-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                        <span>PANITIA ASESMEN SUMATIF RESMI</span>
                    </div>
                    <h1 class="text-2xl font-black tracking-tight text-white">{{ $school->name }}</h1>
                    <p class="text-xs text-slate-300 mt-0.5">
                        {{ $assessment->name }} &bull; Tahun Ajaran <strong class="text-white">{{ $assessment->academic_year }}</strong> (Semester {{ $assessment->semester }})
                    </p>
                </div>
            </div>

            <!-- Auto-Engine Action Bar -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('students') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm transition flex items-center space-x-2 cursor-pointer ring-1 ring-blue-400/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    <span>1. Input Data Murid</span>
                </a>

                @if($stats['students_count'] > 0)
                    <!-- Trigger Alokasi Ruang Manual -->
                    <form action="{{ route('engine.allocate-seats') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="strategy" value="interleaved_class">
                        <button type="submit" class="bg-slate-800/90 hover:bg-slate-700 text-slate-200 hover:text-white font-semibold text-xs px-3.5 py-2.5 rounded-lg border border-slate-700 transition flex items-center space-x-1.5 cursor-pointer">
                            <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Hitung Ulang Kursi</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if($stats['students_count'] === 0)
        <!-- ONBOARDING CALLOUT: LANGKAH 1 (KOSONGAN DENGAN STYLE ESTETIK) -->
        <div class="bg-gradient-to-r from-blue-950 via-slate-900 to-slate-900 border border-blue-500/40 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
            <div class="space-y-2 relative z-10">
                <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-500/20 text-sky-300 border border-sky-400/30">
                    <span>✨</span>
                    <span>MULAI DENGAN INPUT MURID</span>
                </span>
                <h2 class="text-xl font-black tracking-tight text-white">Database Murid Masih Bersih & Kosong</h2>
                <p class="text-xs text-slate-300 max-w-2xl leading-relaxed">
                    Sistem PUSAKA bekerja secara otomatis. Buka file Excel atau Dapodik Anda, lalu copy-paste nama siswa ke menu murid. <strong>Nomor peserta, ruangan, kartu ujian, label meja, denah, dan berita acara akan langsung aktif seketika!</strong>
                </p>
            </div>
            <a href="{{ route('students') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-6 py-3 rounded-xl shadow-md transition shrink-0 flex items-center space-x-2 cursor-pointer ring-1 ring-blue-400/40">
                <span>Input / Paste Data Murid Sekarang →</span>
            </a>
        </div>
    @endif

    <!-- 3 Langkah Alur Kerja PUSAKA (Visual Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Tahap 1 -->
        <div class="bg-white rounded-xl border {{ $stats['students_count'] > 0 ? 'border-blue-500/50 ring-1 ring-blue-500/10' : 'border-slate-200' }} p-5 shadow-xs transition hover:border-blue-400 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold {{ $stats['students_count'] > 0 ? 'text-blue-800 bg-blue-100/70 border border-blue-200' : 'text-slate-700 bg-slate-100' }} px-2.5 py-0.5 rounded-full">
                        Tahap 1
                    </span>
                    <span class="text-xs font-mono font-bold text-slate-500">{{ $stats['students_count'] }} Murid</span>
                </div>
                <h3 class="font-bold text-slate-900 text-sm">Input Database Murid</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                    Masukkan daftar nama, kelas, dan NIS murid. Nilai NIS akan otomatis menjadi Nomor Peserta ujian.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('students') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1.5">
                    <span>Buka Data Murid</span>
                    <span>→</span>
                </a>
            </div>
        </div>

        <!-- Tahap 2 -->
        <div class="bg-white rounded-xl border {{ $stats['allocated_count'] > 0 ? 'border-blue-500/50 ring-1 ring-blue-500/10' : 'border-slate-200' }} p-5 shadow-xs transition hover:border-blue-400 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold {{ $stats['allocated_count'] > 0 ? 'text-sky-800 bg-sky-100/70 border border-sky-200' : 'text-slate-700 bg-slate-100' }} px-2.5 py-0.5 rounded-full">
                        Tahap 2 (Otomatis)
                    </span>
                    <span class="text-xs font-mono font-bold text-slate-500">{{ $stats['allocated_count'] }} Kursi</span>
                </div>
                <h3 class="font-bold text-slate-900 text-sm">Alokasi Ruang & Pengawas</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                    Sistem otomatis membagi kursi ujian dengan metode campur silang kelas serta me-rolling guru pengawas.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('rooms') }}" class="text-xs font-semibold text-slate-700 hover:text-blue-700 flex items-center gap-1.5">
                    <span>Atur Ruang & Denah Meja</span>
                    <span>→</span>
                </a>
            </div>
        </div>

        <!-- Tahap 3 -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs transition hover:border-blue-400 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-amber-900 bg-amber-100/80 border border-amber-300 px-2.5 py-0.5 rounded-full">
                        Tahap 3 (Siap Cetak)
                    </span>
                    <span class="text-xs font-mono font-bold text-slate-500">6 Format</span>
                </div>
                <h3 class="font-bold text-slate-900 text-sm">Hub Dokumen Cetak</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                    Seluruh berkas administrasi ujian (kartu, label meja, denah, absen, berita acara) siap dicetak presisi.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <span class="text-xs font-medium text-slate-500">Pilih berkas cetak di bawah ini</span>
            </div>
        </div>
    </div>

    <!-- Quick Metrics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Total Murid</span>
            <div class="text-2xl font-black text-slate-900 mt-1 font-mono">{{ $stats['students_count'] }}</div>
            <span class="text-[11px] text-blue-600 font-medium">Siswa Terdaftar</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Status Alokasi</span>
            <div class="text-2xl font-black text-slate-900 mt-1 font-mono">{{ $stats['allocated_count'] }}</div>
            <span class="text-[11px] {{ $stats['allocated_count'] > 0 ? 'text-blue-600' : 'text-slate-400' }} font-medium">
                {{ $stats['allocated_count'] > 0 ? 'Otomatis Terpetakan' : 'Menunggu Input Murid' }}
            </span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Ruang Ujian</span>
            <div class="text-2xl font-black text-slate-900 mt-1 font-mono">{{ $stats['rooms_count'] }}</div>
            <span class="text-[11px] text-slate-500">Kapasitas: {{ $stats['total_capacity'] }}</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Pengawas</span>
            <div class="text-2xl font-black text-slate-900 mt-1 font-mono">{{ $stats['proctors_count'] }}</div>
            <span class="text-[11px] text-slate-500">Guru Bertugas</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Mata Ujian</span>
            <div class="text-2xl font-black text-slate-900 mt-1 font-mono">{{ $stats['schedules_count'] }}</div>
            <span class="text-[11px] text-slate-500">Mata Pelajaran</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Kesiapan Cetak</span>
            <div class="text-2xl font-black {{ $stats['students_count'] > 0 ? 'text-blue-600' : 'text-slate-400' }} mt-1 font-mono">
                {{ $stats['students_count'] > 0 ? 'SIAP' : 'STANDBY' }}
            </div>
            <span class="text-[11px] text-slate-500">6 Format Dokumen</span>
        </div>
    </div>

    <!-- SEKSI UTAMA: HUB CETAK DOKUMEN OTOMATIS (PUSAKA PRINT CENTER) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span>🖨️</span>
                    <span>Hub Dokumen Administrasi Siap Cetak (A4 / F4)</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Seluruh format administrasi ujian terisi otomatis sesuai database murid.</p>
            </div>
            <span class="text-xs font-bold text-blue-800 bg-blue-100/70 px-3 py-1 rounded-full border border-blue-200 self-start sm:self-auto">
                Auto-Generate Siap Cetak
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- 1. Kartu Peserta Ujian -->
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/40 hover:bg-white hover:border-blue-400 transition shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500 uppercase font-mono">Dokumen 01</span>
                        <span class="text-[10px] bg-blue-50 text-blue-700 font-bold px-2 py-0.5 rounded border border-blue-200">Format Kartu Foto</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Kartu Peserta Asesmen</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Sesuai standar fisik: kop 4 baris, garis tebal, nomor peserta dari NIS, kotak bordered nama, dan pas foto di tengah.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200">
                    <a href="{{ route('print.student-cards') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold py-2 px-3 rounded-lg shadow-xs transition">
                        <span>🖨️ Cetak Kartu Peserta</span>
                    </a>
                </div>
            </div>

            <!-- 2. Label Nomor Meja -->
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/40 hover:bg-white hover:border-blue-400 transition shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500 uppercase font-mono">Dokumen 02</span>
                        <span class="text-[10px] bg-blue-50 text-blue-700 font-bold px-2 py-0.5 rounded border border-blue-200">2 Format Meja</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Nomor & Label Meja</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Pilihan cetak <strong>Nomor Meja Saja</strong> (angka besar permanen per ruang) atau <strong>Label Meja Peserta</strong> (lengkap dengan nama siswa dan pengesahan).
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200 space-y-2">
                    <a href="{{ route('print.desk-numbers') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold py-2 px-3 rounded-lg shadow-xs transition">
                        <span>🔢 Cetak Nomor Meja Saja</span>
                    </a>
                    <a href="{{ route('print.desk-labels') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold py-1.5 px-3 rounded-lg transition border border-slate-300">
                        <span>👤 Label Meja Peserta (Lengkap)</span>
                    </a>
                </div>
            </div>

            <!-- 3. Daftar Hadir Pengawas -->
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/40 hover:bg-white hover:border-blue-400 transition shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500 uppercase font-mono">Dokumen 03</span>
                        <span class="text-[10px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded border border-slate-200">Per Sesi Ujian</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Daftar Hadir Pengawas</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Formulir presensi resmi kehadiran guru pengawas per sesi ujian, lengkap dengan ruang tugas, jam hadir, dan tanda tangan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200">
                    <a href="{{ route('print.attendance-list') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2 px-3 rounded-lg transition">
                        <span>🖨️ Cetak Absen Pengawas</span>
                    </a>
                </div>
            </div>

            <!-- 4. Berita Acara Ujian -->
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/40 hover:bg-white hover:border-blue-400 transition shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500 uppercase font-mono">Dokumen 04</span>
                        <span class="text-[10px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded border border-slate-200">Dokumen Sakral</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Berita Acara Pelaksanaan</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Lembar berita acara ruangan lengkap dengan rekap hadir/tidak hadir dan tanda tangan pengawas ruang.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200">
                    <a href="{{ route('print.official-report') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2 px-3 rounded-lg transition">
                        <span>🖨️ Cetak Berita Acara</span>
                    </a>
                </div>
            </div>

            <!-- 5. Denah Meja & Banner Pintu -->
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/40 hover:bg-white hover:border-blue-400 transition shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500 uppercase font-mono">Dokumen 05</span>
                        <span class="text-[10px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded border border-slate-200">Denah & Pintu</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Denah Ruang & Label Pintu</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Murni denah tata letak meja peserta berkode warna jenjang kelas, serta penanda label pintu masuk ruangan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200 space-y-2">
                    <a href="{{ route('print.room-layout') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2 px-3 rounded-lg transition">
                        <span>🗺️ Cetak Denah Tempat Duduk</span>
                    </a>
                    <a href="{{ route('print.room-door-labels') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold py-1.5 px-3 rounded-lg transition border border-slate-300">
                        <span>🚪 Cetak Label Pintu Ruang</span>
                    </a>
                </div>
            </div>

            <!-- 6. ID Card Panitia & Pengawas -->
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/40 hover:bg-white hover:border-blue-400 transition shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-500 uppercase font-mono">Dokumen 06</span>
                        <span class="text-[10px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded border border-slate-200">Tanda Pengenal</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Kartu Panitia & Pengawas</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Kartu identitas resmi panitia pelaksana dan guru pengawas asesmen standar ukuran kartu B2.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200">
                    <a href="{{ route('print.proctor-cards') }}" target="_blank" class="w-full inline-flex items-center justify-center space-x-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2 px-3 rounded-lg transition">
                        <span>🖨️ Cetak ID Card Panitia</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Ringkasan Ruangan Ujian -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Distribusi Peserta per Ruang Ujian</h2>
            <a href="{{ route('rooms') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">Lihat Detail Denah Meja →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Kode Ruang</th>
                        <th class="px-6 py-3">Nama Ruang</th>
                        <th class="px-6 py-3 text-center">Kapasitas</th>
                        <th class="px-6 py-3 text-center">Terisi</th>
                        <th class="px-6 py-3">Rentang Nomor Peserta</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($rooms as $r)
                    @php
                        $firstAlloc = $r->seatAllocations()->where('assessment_id', $assessment->id)->orderBy('seat_number')->first();
                        $lastAlloc = $r->seatAllocations()->where('assessment_id', $assessment->id)->orderBy('seat_number', 'desc')->first();
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-3.5 font-mono font-bold text-slate-900">{{ $r->code }}</td>
                        <td class="px-6 py-3.5 font-medium text-slate-900">{{ $r->name }}</td>
                        <td class="px-6 py-3.5 text-center">{{ $r->capacity }} Meja</td>
                        <td class="px-6 py-3.5 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $r->seat_allocations_count > 0 ? 'bg-blue-50 text-blue-800 border border-blue-200' : 'bg-slate-100 text-slate-500' }}">
                                {{ $r->seat_allocations_count }} Siswa
                            </span>
                        </td>
                        <td class="px-6 py-3.5 font-mono text-slate-600">
                            @if($firstAlloc && $lastAlloc)
                                {{ $firstAlloc->exam_number }} s.d. {{ $lastAlloc->exam_number }}
                            @else
                                <span class="text-slate-400 italic">Belum ada murid</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-right space-x-2">
                            <a href="{{ route('print.official-report', ['room_id' => $r->id]) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold underline">Berita Acara</a>
                            <span class="text-slate-300">|</span>
                            <a href="{{ route('print.room-layout', ['room_id' => $r->id]) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold underline">Denah</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
