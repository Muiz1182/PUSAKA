@extends('layouts.app')

@section('title', 'Jadwal & Pengawas Ujian')

@section('content')
<div class="space-y-6" x-data="{ 
    showAddProctorModal: false, 
    showImportModal: false,
    showPasteModal: false,
    importTab: 'file',
    editProctorData: null,
    showAddScheduleModal: false,
    editScheduleData: null,
    sampleProctorData: `Ahmad Fauzi, S.Pd.\t19810415 200604 1 012\tPengawas\t01\nRina Marlina, M.Pd.\t19850220 200903 2 008\tPengawas\t02\nBudi Santoso, S.Si.\t19790812 200501 1 007\tPengawas\t03\nDewi Sartika, S.Pd.\t19871103 201101 2 015\tPengawas\t04\nEko Prasetyo, S.Sos.\t19830625 200801 1 011\tPengawas\t05\nFitriani, S.Pd.I.\t19880914 201403 2 004\tPengawas\t06\nLutfi Zulkarnain, S.Kom.\t19930817 201903 1 008\tProktor\t07`
}">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center space-x-1.5 text-[10px] font-bold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-full border border-sky-200 mb-1.5">
                <span>LANGKAH 3</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Jadwal & Pengawas Ujian</h1>
            <p class="text-xs text-slate-600 mt-1 max-w-2xl leading-relaxed">
                Kelola daftar guru pengawas ujian dan jadwal mata pelajaran. Gunakan otomasi rolling agar pembagian jadwal adil tanpa bentrok mata pelajaran yang diampu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Tombol Tambah Pengawas -->
            <button type="button" @click="showAddProctorModal = true" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-3.5 py-2.5 rounded-lg shadow-sm transition flex items-center space-x-1.5 cursor-pointer ring-1 ring-blue-400/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>+ Tambah Pengawas</span>
            </button>

            <!-- Tombol Import Pengawas -->
            <button type="button" @click="showImportModal = true; importTab = 'file'" class="bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-semibold text-xs px-3.5 py-2.5 rounded-lg border border-slate-700 transition flex items-center space-x-1.5 cursor-pointer shadow-xs">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <span>📥 Import Pengawas</span>
            </button>

            <!-- Tombol Export Excel -->
            <a href="{{ route('proctors.export-excel') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-3.5 py-2.5 rounded-lg shadow-sm transition flex items-center space-x-1.5 cursor-pointer ring-1 ring-emerald-400/30" title="Download Rekap Pengawas & Jadwal ke File Excel (.xls)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>📊 Export Excel</span>
            </a>

            @if($proctors->count() > 0 && $schedules->count() > 0)
                <!-- Trigger Rolling Pengawas -->
                <form action="{{ route('engine.proctor-schedule') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-blue-700 hover:bg-blue-600 text-white font-bold text-xs px-3.5 py-2.5 rounded-lg shadow-sm transition flex items-center space-x-1.5 cursor-pointer">
                        <span>⚡ Otomasi Rolling Pengawas</span>
                    </button>
                </form>
            @endif

            <a href="{{ route('print.attendance-list') }}" target="_blank" class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs px-3 py-2.5 rounded-lg border border-slate-300 transition" title="Cetak Formulir Daftar Hadir Pengawas Ruang">
                📋 Absen Pengawas
            </a>

            <a href="{{ route('print.proctor-cards') }}" target="_blank" class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs px-3 py-2.5 rounded-lg border border-slate-300 transition">
                🖨️ Cetak ID Card
            </a>

            @if($proctors->count() > 0)
                <form action="{{ route('proctors.reset') }}" method="POST" onsubmit="return confirm('Kosongkan semua data pengawas?')" class="inline">
                    @csrf
                    <button type="submit" class="bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs px-3 py-2.5 rounded-lg transition cursor-pointer">
                        Reset Pengawas
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- 2 Kolom: Daftar Guru/Pengawas & Jadwal Asesmen -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Daftar Pengawas & Beban Mengawas -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Daftar Guru / Pengawas</h2>
                        <span class="text-[11px] text-slate-500 font-mono">Total: {{ $proctors->count() }} orang</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('proctors.export-excel') }}" class="text-[11px] text-emerald-700 hover:text-emerald-900 font-bold flex items-center space-x-1" title="Unduh Daftar Pengawas ke Excel">
                            <span>📊 Unduh Excel</span>
                        </a>
                        <span class="text-slate-300">|</span>
                        <button type="button" @click="showAddProctorModal = true" class="text-xs text-blue-700 hover:text-blue-900 font-bold underline cursor-pointer">
                            + Tambah
                        </button>
                    </div>
                </div>

                @if($proctors->isEmpty())
                    <!-- Empty State Pengawas -->
                    <div class="p-8 text-center">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl">
                            👨‍🏫
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm">Belum Ada Data Pengawas</h3>
                        <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto leading-relaxed">
                            Masukkan daftar nama guru pengawas asesmen untuk dapat di-rolling otomatis.
                        </p>
                        <div class="mt-5 flex flex-col gap-2">
                            <button type="button" @click="showImportModal = true; importTab = 'file'" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs py-2 px-3 rounded-lg shadow-sm cursor-pointer flex items-center justify-center space-x-1.5">
                                <span>📥 Import File (Excel / CSV)</span>
                            </button>
                            <button type="button" @click="showImportModal = true; importTab = 'paste'" class="w-full bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-semibold text-xs py-2 px-3 rounded-lg cursor-pointer flex items-center justify-center space-x-1.5">
                                <span>📋 Paste dari Spreadsheet</span>
                            </button>
                            <button type="button" @click="showAddProctorModal = true" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs py-2 px-3 rounded-lg cursor-pointer">
                                + Tambah Manual
                            </button>
                        </div>
                    </div>
                @else
                    <div class="divide-y divide-slate-200 max-h-[550px] overflow-y-auto">
                        @foreach($proctors as $p)
                        <div class="p-3.5 hover:bg-slate-50 transition flex items-center justify-between text-xs">
                            <div class="flex-1 pr-2">
                                <div class="flex items-center space-x-2">
                                    <span class="bg-blue-700 text-white font-mono font-black px-1.5 py-0.5 rounded text-[11px] shrink-0 shadow-2xs">
                                        {{ $p->code ?? sprintf('%02d', $loop->iteration) }}
                                    </span>
                                    <span class="font-bold text-slate-900 uppercase truncate">{{ $p->name }}</span>
                                </div>
                                <div class="text-slate-500 text-[11px] mt-0.5 pl-7">
                                    Jabatan: <span class="capitalize font-semibold text-slate-700">{{ $p->role }}</span>
                                    @if($p->nip) &bull; <span class="font-mono text-slate-400 text-[10px]">NIP: {{ $p->nip }}</span>@endif
                                </div>
                            </div>
                            <div class="text-right flex items-center space-x-2 shrink-0">
                                <span class="inline-block bg-blue-50 text-blue-800 border border-blue-200 font-bold px-2 py-0.5 rounded text-[10px] font-mono">
                                    {{ $p->assignments_count }} Tugas
                                </span>
                                <button type="button" @click="editProctorData = {{ json_encode($p) }}" class="text-slate-400 hover:text-slate-700 text-xs cursor-pointer p-1" title="Edit">
                                    ✏️
                                </button>
                                <form action="{{ route('proctors.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pengawas {{ $p->name }}?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-700 text-xs cursor-pointer p-1" title="Hapus">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Jadwal Ujian & Alokasi Ruang -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <h2 class="text-sm font-bold text-slate-900">Jadwal Asesmen & Distribusi Pengawas per Ruang</h2>
                            <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded-full border border-blue-200">
                                {{ $schedules->count() }} Mata Pelajaran
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Daftar mata pelajaran, waktu ujian, dan penugasan pengawas di seluruh ruangan.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <!-- Tombol Tambah Jadwal Manual -->
                        <button type="button" @click="showAddScheduleModal = true" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-3 py-1.5 rounded-lg shadow-sm transition flex items-center space-x-1 cursor-pointer ring-1 ring-blue-400/30">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>+ Tambah Jadwal</span>
                        </button>

                        @if($schedules->isEmpty())
                            <form action="{{ route('proctors.generate-schedules') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs px-3 py-1.5 rounded-lg shadow-sm cursor-pointer transition flex items-center space-x-1">
                                    <span>⚡ Jadwal Standar (11 Mapel)</span>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('proctors.generate-schedules') }}" method="POST" class="inline" onsubmit="return confirm('Buat ulang jadwal standar resmi 6 hari (11 mapel)? Jadwal saat ini akan ditimpa.')">
                                @csrf
                                <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs px-2.5 py-1.5 rounded-lg border border-slate-300 transition" title="Isi Ulang Template Resmi (11 Mapel)">
                                    ⚡ Jadwal Resmi
                                </button>
                            </form>
                            <a href="{{ route('proctors.export-excel') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs px-2.5 py-1.5 rounded-lg shadow-sm transition flex items-center space-x-1" title="Unduh Matriks Jadwal ke Excel">
                                <span>📊 Excel</span>
                            </a>
                            <a href="{{ route('print.proctor-matrix') }}" target="_blank" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs px-2.5 py-1.5 rounded-lg shadow-sm transition" title="Cetak Matriks Pengawas">
                                🖨️ Matriks
                            </a>
                            <form action="{{ route('proctors.schedules.reset') }}" method="POST" class="inline" onsubmit="return confirm('Kosongkan semua jadwal ujian?')">
                                @csrf
                                <button type="submit" class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 font-semibold text-xs px-2 py-1.5 rounded-lg border border-transparent hover:border-rose-200 transition" title="Kosongkan Semua Jadwal">
                                    🗑️ Reset
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                @if($schedules->isEmpty())
                    <!-- Empty State Jadwal -->
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 text-3xl">
                            📅
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Belum Ada Jadwal Ujian Terdaftar</h3>
                        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto leading-relaxed">
                            Tambahkan mata pelajaran dan waktu ujian secara manual atau muat otomatis 11 mata pelajaran sesuai jadwal resmi sekolah.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                            <button type="button" @click="showAddScheduleModal = true" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm cursor-pointer transition flex items-center space-x-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>+ Input Jadwal Manual</span>
                            </button>
                            <form action="{{ route('proctors.generate-schedules') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs px-4 py-2.5 rounded-lg shadow-sm cursor-pointer transition">
                                    ⚡ Muat 11 Mata Pelajaran Resmi →
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    @php
                        $groupedSchedules = $schedules->groupBy(function($item) {
                            return $item->exam_date ? $item->exam_date->format('Y-m-d') : 'unknown';
                        });
                        $dayNumber = 1;
                    @endphp

                    <div class="divide-y divide-slate-200">
                        @foreach($groupedSchedules as $dateKey => $daySchedules)
                        @php
                            $firstSchedule = $daySchedules->first();
                            $currentDate = $firstSchedule->exam_date;
                        @endphp
                        <div class="p-5 space-y-4 hover:bg-slate-50/40 transition">
                            <!-- Header Hari dan Tanggal -->
                            <div class="flex items-center justify-between pb-2.5 border-b border-slate-200/80">
                                <div class="flex items-center space-x-3">
                                    <span class="w-7 h-7 rounded-lg bg-blue-700 text-white font-bold text-xs flex items-center justify-center font-mono shadow-xs">
                                        {{ $dayNumber++ }}
                                    </span>
                                    <div>
                                        <h3 class="font-bold text-slate-900 text-sm">
                                            {{ $currentDate ? $currentDate->translatedFormat('l, d F Y') : 'Hari Belum Terjadwal' }}
                                        </h3>
                                        <p class="text-[11px] text-slate-500 font-medium">
                                            {{ $daySchedules->count() }} Mata Pelajaran
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- List Mata Pelajaran pada Hari Ini -->
                            <div class="space-y-3">
                                @foreach($daySchedules as $s)
                                <div class="bg-white border border-slate-200 rounded-xl p-3.5 shadow-xs hover:border-blue-300 transition space-y-2.5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <!-- Waktu / Jam Ujian -->
                                            <span class="bg-slate-900 text-white font-mono font-bold px-2.5 py-1 rounded text-xs shadow-xs">
                                                {{ $s->time_start }} – {{ $s->time_end }} WIB
                                            </span>
                                            <!-- Nama Mata Pelajaran -->
                                            <span class="font-bold text-slate-900 text-sm">
                                                {{ $s->subject_name }}
                                            </span>
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $s->class_level ?? 'Semua Tingkat' }}
                                            </span>
                                        </div>

                                        <!-- Aksi Edit & Hapus -->
                                        <div class="flex items-center space-x-1 shrink-0 self-end sm:self-auto">
                                            <button type="button" @click="editScheduleData = {
                                                id: {{ $s->id }},
                                                exam_date: '{{ $s->exam_date?->format('Y-m-d') }}',
                                                session_number: {{ $s->session_number ?? 1 }},
                                                time_start: '{{ $s->time_start }}',
                                                time_end: '{{ $s->time_end }}',
                                                subject_name: '{{ addslashes($s->subject_name) }}',
                                                class_level: '{{ addslashes($s->class_level ?? 'Semua Tingkat') }}'
                                            }" class="text-slate-400 hover:text-blue-600 p-1.5 rounded hover:bg-blue-50 transition cursor-pointer" title="Edit Jadwal">
                                                ✏️
                                            </button>
                                            <form action="{{ route('proctors.schedules.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal mata pelajaran {{ $s->subject_name }} ({{ $s->time_start }} - {{ $s->time_end }})?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-rose-600 p-1.5 rounded hover:bg-rose-50 transition cursor-pointer" title="Hapus Jadwal">
                                                    🗑️
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Grid Penugasan Ruang pada Mapel Ini (Sistem Kode Pengawas) -->
                                    <div class="pt-2 border-t border-slate-100">
                                        @if($s->assignments->isEmpty())
                                            <div class="bg-slate-50 border border-dashed border-slate-200 rounded-lg p-2.5 text-center text-[11px] text-slate-400">
                                                Pengawas ruang belum di-rolling untuk mata pelajaran ini. Klik tombol <strong>"⚡ Otomasi Rolling Pengawas"</strong> di atas.
                                            </div>
                                        @else
                                            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-1.5 text-xs">
                                                @foreach($s->assignments as $assign)
                                                <div class="border border-slate-200 bg-white hover:border-blue-400 rounded-lg p-1.5 shadow-2xs text-center transition cursor-help" title="{{ $assign->room->code }}: [Kode {{ $assign->proctor->code ?? '-' }}] {{ $assign->proctor->name }} ({{ $assign->proctor->role }})">
                                                    <div class="text-[10px] font-bold text-slate-500 font-mono">
                                                        {{ $assign->room->code }}
                                                    </div>
                                                    <div class="mt-0.5 inline-block bg-blue-700 text-white font-mono font-black text-xs px-2 py-0.5 rounded shadow-2xs">
                                                        {{ $assign->proctor->code ?? '-' }}
                                                    </div>
                                                    <div class="text-[9px] text-slate-600 truncate mt-0.5" title="{{ $assign->proctor->name }}">
                                                        {{ \Illuminate\Support\Str::limit($assign->proctor->name, 10) }}
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH SATU PENGAWAS -->
    <div x-show="showAddProctorModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-bold text-base">👨‍🏫 Tambah Guru / Pengawas</h3>
                <button type="button" @click="showAddProctorModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form action="{{ route('proctors.store') }}" method="POST" class="p-6 space-y-3">
                @csrf
                <div class="grid grid-cols-4 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode *</label>
                        <input type="text" name="code" placeholder="01" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono font-bold text-center">
                    </div>
                    <div class="col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
                        <input type="text" name="name" required placeholder="Contoh: Ahmad Fauzi, S.Pd." class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIP (Opsional)</label>
                        <input type="text" name="nip" placeholder="Contoh: 19810415..." class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan / Tugas</label>
                        <select name="role" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                            <option value="pengawas">Pengawas Ruang</option>
                            <option value="panitia">Panitia Pelaksana</option>
                            <option value="proktor">Proktor</option>
                            <option value="teknisi">Teknisi</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showAddProctorModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2 rounded-lg shadow-sm">
                        Simpan Pengawas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: IMPORT DATA PENGAWAS (FILE UPLOAD & PASTE SPREADSHEET) -->
    <div x-show="showImportModal || showPasteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-xl w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base flex items-center space-x-2">
                        <span>📥</span>
                        <span>Import Data Guru / Pengawas</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Unggah file spreadsheet (Excel / CSV) atau salin data langsung dari tabel Anda.</p>
                </div>
                <button type="button" @click="showImportModal = false; showPasteModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>

            <!-- Tab Selector -->
            <div class="flex border-b border-slate-200 bg-slate-50 text-xs font-bold">
                <button type="button" @click="importTab = 'file'" :class="importTab === 'file' ? 'border-b-2 border-blue-600 text-blue-700 bg-white' : 'text-slate-600 hover:text-slate-900'" class="flex-1 py-3 px-4 text-center transition flex items-center justify-center space-x-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <span>Upload File (Excel / CSV)</span>
                </button>
                <button type="button" @click="importTab = 'paste'" :class="importTab === 'paste' ? 'border-b-2 border-blue-600 text-blue-700 bg-white' : 'text-slate-600 hover:text-slate-900'" class="flex-1 py-3 px-4 text-center transition flex items-center justify-center space-x-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Paste dari Spreadsheet</span>
                </button>
            </div>

            <!-- TAB 1: UPLOAD FILE EXCEL / CSV -->
            <div x-show="importTab === 'file'" class="p-6 space-y-4">
                <div class="bg-blue-50/70 border border-blue-200 rounded-xl p-3.5 flex items-start justify-between gap-3">
                    <div class="text-xs text-blue-900 space-y-1">
                        <div class="font-bold flex items-center space-x-1.5 text-blue-950">
                            <span>💡 Format Kolom Spreadsheet:</span>
                        </div>
                        <p class="font-mono text-[11px] text-blue-800 bg-white/70 px-2 py-1 rounded border border-blue-200">
                            [No] [Nama Lengkap & Gelar] [NIP] [Jabatan] [Kode]
                        </p>
                        <p class="text-[11px] text-blue-700">Mendukung format file <strong>.xlsx, .xls, .csv, dan .txt</strong>.</p>
                    </div>
                    <a href="{{ route('proctors.template-import') }}" class="shrink-0 bg-white hover:bg-blue-50 text-blue-700 hover:text-blue-900 border border-blue-300 font-bold text-xs px-3 py-1.5 rounded-lg shadow-2xs transition flex items-center space-x-1" title="Unduh Contoh Template Format Excel / CSV">
                        <span>📥 Template CSV</span>
                    </a>
                </div>

                <form action="{{ route('proctors.import-file') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Berkas Spreadsheet *</label>
                        <div class="border-2 border-dashed border-slate-300 hover:border-blue-500 rounded-xl p-6 text-center bg-slate-50/60 hover:bg-blue-50/20 transition cursor-pointer relative">
                            <input type="file" name="file" required accept=".xlsx,.xls,.csv,.txt" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" @change="$refs.selectedFileName.textContent = $event.target.files[0]?.name || 'Pilih file'">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mx-auto mb-2 text-lg">
                                📊
                            </div>
                            <p class="text-xs font-bold text-slate-800" x-ref="selectedFileName">Klik untuk memilih file Excel / CSV</p>
                            <p class="text-[11px] text-slate-500 mt-1">Ukuran maksimal file: 10 MB</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="showImportModal = false; showPasteModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-5 py-2 rounded-lg shadow-sm cursor-pointer transition">
                            🚀 Upload & Proses Import
                        </button>
                    </div>
                </form>
            </div>

            <!-- TAB 2: COPY-PASTE LANGSUNG -->
            <div x-show="importTab === 'paste'" class="p-6 space-y-3">
                <form action="{{ route('proctors.import-paste') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-bold text-slate-800 uppercase">Area Paste Teks</label>
                            <button type="button" @click="$refs.proctorTextarea.value = sampleProctorData" class="text-xs text-blue-600 hover:text-blue-800 font-semibold underline cursor-pointer">
                                + Isi Contoh 7 Guru Cepat
                            </button>
                        </div>
                        <textarea x-ref="proctorTextarea" name="raw_data" rows="7" required placeholder="Contoh:&#10;Ahmad Fauzi, S.Pd.	19810415 200604 1 012	Pengawas	01&#10;Rina Marlina, M.Pd.	19850220 200903 2 008	Pengawas	02" class="w-full font-mono text-xs border border-slate-300 rounded-lg p-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                        <p class="text-[11px] text-slate-500 mt-1">Gunakan pemisah tab (otomatis saat copy dari spreadsheet/Excel) atau titik koma.</p>
                    </div>
                    <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="showImportModal = false; showPasteModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-5 py-2 rounded-lg shadow-sm cursor-pointer">
                            Simpan Semua Pengawas →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: EDIT PENGAWAS -->
    <div x-show="editProctorData !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-bold text-base">✏️ Edit Data Pengawas</h3>
                <button type="button" @click="editProctorData = null" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form :action="'/pengawas-panitia/' + (editProctorData ? editProctorData.id : '')" method="POST" class="p-6 space-y-3">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-4 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode *</label>
                        <input type="text" name="code" :value="editProctorData ? editProctorData.code : ''" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono font-bold text-center">
                    </div>
                    <div class="col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
                        <input type="text" name="name" :value="editProctorData ? editProctorData.name : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIP</label>
                        <input type="text" name="nip" :value="editProctorData ? editProctorData.nip : ''" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan / Tugas</label>
                        <select name="role" :value="editProctorData ? editProctorData.role : 'pengawas'" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                            <option value="pengawas">Pengawas Ruang</option>
                            <option value="panitia">Panitia Pelaksana</option>
                            <option value="proktor">Proktor</option>
                            <option value="teknisi">Teknisi</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editProctorData = null" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2 rounded-lg shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: TAMBAH SATU JADWAL MAPEL -->
    <div x-show="showAddScheduleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base flex items-center space-x-2">
                        <span>📅</span>
                        <span>Tambah Jadwal Mata Pelajaran</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Input mata pelajaran, tanggal ujian, dan waktu pelaksanaan.</p>
                </div>
                <button type="button" @click="showAddScheduleModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form action="{{ route('proctors.schedules.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mata Pelajaran *</label>
                    <input type="text" name="subject_name" required placeholder="Contoh: Bahasa Indonesia, Matematika, IPA..." class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Ujian *</label>
                        <input type="date" name="exam_date" required value="{{ $assessment->start_date ? \Carbon\Carbon::parse($assessment->start_date)->format('Y-m-d') : date('Y-m-d') }}" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat / Sasaran Kelas</label>
                        <select name="class_level" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="Semua Tingkat">Semua Tingkat (Kelas VII, VIII, IX)</option>
                            <option value="Kelas VII">Khusus Kelas VII</option>
                            <option value="Kelas VIII">Khusus Kelas VIII</option>
                            <option value="Kelas IX">Khusus Kelas IX</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai (WIB) *</label>
                        <input type="text" name="time_start" required value="07.00" placeholder="07.00" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai (WIB) *</label>
                        <input type="text" name="time_end" required value="09.00" placeholder="09.00" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showAddScheduleModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-5 py-2 rounded-lg shadow-sm">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 5: EDIT JADWAL MAPEL -->
    <div x-show="editScheduleData !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base flex items-center space-x-2">
                        <span>✏️</span>
                        <span>Edit Jadwal Mata Pelajaran</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Perbarui tanggal, waktu, atau nama mata pelajaran.</p>
                </div>
                <button type="button" @click="editScheduleData = null" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form :action="'/pengawas-panitia/schedules/' + (editScheduleData ? editScheduleData.id : '')" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="session_number" :value="editScheduleData ? editScheduleData.session_number : 1">

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mata Pelajaran *</label>
                    <input type="text" name="subject_name" :value="editScheduleData ? editScheduleData.subject_name : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Ujian *</label>
                        <input type="date" name="exam_date" :value="editScheduleData ? editScheduleData.exam_date : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat / Sasaran Kelas</label>
                        <select name="class_level" :value="editScheduleData ? editScheduleData.class_level : 'Semua Tingkat'" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="Semua Tingkat">Semua Tingkat (Kelas VII, VIII, IX)</option>
                            <option value="Kelas VII">Khusus Kelas VII</option>
                            <option value="Kelas VIII">Khusus Kelas VIII</option>
                            <option value="Kelas IX">Khusus Kelas IX</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai (WIB) *</label>
                        <input type="text" name="time_start" :value="editScheduleData ? editScheduleData.time_start : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai (WIB) *</label>
                        <input type="text" name="time_end" :value="editScheduleData ? editScheduleData.time_end : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editScheduleData = null" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-5 py-2 rounded-lg shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
