@extends('layouts.print')

@section('title', 'Cetak Kartu Peserta Ujian')
@section('document-name', 'Kartu Peserta Ujian - ' . ($school->card_school_name ?? $school->name))
@section('page-size', '215mm 330mm')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '4mm 5mm')
@section('page-info', 'Format: 9 Kartu / Lembar F4 (3x3)')

@section('content')
@php
    $pageMode = $pageMode ?? request('page_mode', 'class_separated');
    $sideMode = $sideMode ?? request('side_mode', 'duplex');

    if ($pageMode === 'class_separated' && ($sortBy ?? 'class') === 'class') {
        // Kelompokkan per kelas terlebih dahulu agar setiap kelas mulai di lembar baru
        $sheets = collect();
        $byClass = $allocations->groupBy(fn($a) => $a->student->class_name);
        foreach ($byClass as $className => $classAllocs) {
            foreach ($classAllocs->chunk(9) as $chunk) {
                $sheets->push($chunk);
            }
        }
    } else {
        // Kontinu: 9 kartu per lembar tersambung tanpa jeda kelas
        $sheets = $allocations->chunk(9);
    }

    $totalPrintedPages = match ($sideMode) {
        'back_master' => 1,
        'front' => $sheets->count(),
        default => $sheets->count() * 2,
    };
@endphp

<!-- Toolbar Kontrol Filter, Sisi Cetak & Urutan (Non-Print) -->
<div class="no-print max-w-5xl mx-auto my-3 bg-slate-900 text-white p-3 rounded-xl border border-slate-800 shadow-xl space-y-2.5 text-xs">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <!-- Ringkasan Cetak -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sky-400 font-bold">Opsi Cetak Kartu:</span>
            @if($sideMode === 'back_master')
                <span class="text-slate-200">Mode Master Belakang: <strong>1 Lembar F4</strong> (9 Kartu Jadwal Asesmen)</span>
            @elseif($sideMode === 'duplex')
                <span class="text-slate-200">Total <strong>{{ $allocations->count() }}</strong> Siswa (<strong>{{ $totalPrintedPages }}</strong> Halaman F4: {{ $sheets->count() }} Depan + {{ $sheets->count() }} Belakang)</span>
            @else
                <span class="text-slate-200">Total <strong>{{ $allocations->count() }}</strong> Siswa (<strong>{{ $sheets->count() }}</strong> Halaman F4 Depan Saja)</span>
            @endif
        </div>

        <!-- Form Kontrol -->
        <form method="GET" action="{{ route('print.student-cards') }}" class="flex flex-wrap items-center gap-2">
            <!-- Sisi Cetak (Depan / Belakang / Bolak-Balik) -->
            <div class="flex items-center space-x-1">
                <label for="side_mode" class="text-slate-300 font-medium">Sisi:</label>
                <select name="side_mode" id="side_mode" onchange="this.form.submit()" class="bg-blue-700 text-white border border-blue-500 rounded px-2 py-1 font-bold focus:outline-none focus:ring-2 focus:ring-sky-400 cursor-pointer">
                    <option value="duplex" {{ $sideMode === 'duplex' ? 'selected' : '' }}>Depan &amp; Belakang (Bolak-Balik)</option>
                    <option value="front" {{ $sideMode === 'front' ? 'selected' : '' }}>Depan Saja (Kartu Peserta)</option>
                    <option value="back_master" {{ $sideMode === 'back_master' ? 'selected' : '' }}>Belakang Saja (1 Lembar Jadwal)</option>
                </select>
            </div>

            @if($sideMode !== 'back_master')
                <!-- Filter Kelas Tertentu -->
                <div class="flex items-center space-x-1">
                    <label for="class_name" class="text-slate-300 font-medium">Kelas:</label>
                    <select name="class_name" id="class_name" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <option value="">Semua Kelas (VII A s/d IX G)</option>
                        @if(isset($allClasses))
                            @foreach($allClasses as $cls)
                                <option value="{{ $cls }}" {{ request('class_name') === $cls ? 'selected' : '' }}>Kelas {{ $cls }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <!-- Urutan Cetak -->
                <div class="flex items-center space-x-1">
                    <label for="sort_by" class="text-slate-300 font-medium">Urutkan:</label>
                    <select name="sort_by" id="sort_by" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <option value="class" {{ ($sortBy ?? 'class') === 'class' ? 'selected' : '' }}>Urut Kelas (VII A s/d IX G)</option>
                        <option value="room" {{ ($sortBy ?? 'class') === 'room' ? 'selected' : '' }}>Urut Ruangan (Ruang 01 s/d 23)</option>
                    </select>
                </div>

                <!-- Mode Halaman -->
                <div class="flex items-center space-x-1">
                    <label for="page_mode" class="text-slate-300 font-medium">Lembar:</label>
                    <select name="page_mode" id="page_mode" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <option value="class_separated" {{ $pageMode === 'class_separated' ? 'selected' : '' }}>Lembar Baru per Kelas</option>
                        <option value="continuous" {{ $pageMode === 'continuous' ? 'selected' : '' }}>Kontinu (Sambung Terus)</option>
                    </select>
                </div>
            @endif

            @if(request('class_name') || request('sort_by') || request('page_mode') || request('side_mode'))
                <a href="{{ route('print.student-cards') }}" class="px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white rounded border border-slate-700 transition text-[11px] font-medium">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Panduan Cetak Bolak-Balik -->
    <div class="pt-2 border-t border-slate-800 text-[11px] text-slate-300 flex flex-wrap items-center justify-between gap-2">
        @if($sideMode === 'duplex')
            <span>
                <strong class="text-amber-300">Tips Cetak Bolak-Balik:</strong>
                Aktifkan <em>Print on both sides (Flip on long edge)</em> pada dialog printer. Posisi jadwal di sisi belakang sudah dicerminkan otomatis agar presisi tepat di belakang tiap kartu peserta.
            </span>
        @elseif($sideMode === 'back_master')
            <span>
                <strong class="text-amber-300">Tips Cetak Manual:</strong>
                Cetak semua halaman <em>Depan Saja</em> terlebih dahulu, balik tumpukan kertas secara mendatar, lalu cetak halaman ini sebanyak jumlah lembar sisi depan.
            </span>
        @else
            <span>
                Menampilkan sisi depan kartu peserta saja. Pilih <em>Depan &amp; Belakang</em> atau <em>Belakang Saja</em> di menu Sisi untuk mencetak jadwal asesmen di belakang kartu.
            </span>
        @endif

        @if(isset($schedules) && $schedules->isEmpty())
            <a href="{{ route('proctors') }}" class="text-amber-300 hover:text-amber-200 underline font-semibold shrink-0">
                Jadwal belum diisi: Atur Jadwal Sekarang
            </a>
        @else
            <span class="text-slate-400 shrink-0">
                Jadwal dimuat: <strong class="text-white">{{ isset($schedules) ? $schedules->count() : 0 }}</strong> mata pelajaran
            </span>
        @endif
    </div>
</div>

@if($sideMode === 'back_master')
    <!-- MODE BELAKANG SAJA: 1 LEMBAR MASTER BERISI 9 KARTU JADWAL ASESMEN -->
    <div class="no-print max-w-[215mm] mx-auto mt-3 mb-1 px-1 flex items-center justify-between text-[11px] text-slate-300">
        <span class="font-bold uppercase tracking-wide text-sky-300">Lembar Master Sisi Belakang (Jadwal Asesmen)</span>
        <span>9 Kartu Identik (3 kolom &times; 3 baris, tinggi 86mm)</span>
    </div>
    <div class="page-sheet !p-[4mm_5mm]" style="font-family: Arial, Helvetica, sans-serif;">
        <div class="grid grid-cols-3 gap-2">
            @for($i = 0; $i < 9; $i++)
                @include('print.partials.student-card-back', [
                    'school' => $school,
                    'assessment' => $assessment,
                    'schedules' => $schedules ?? collect(),
                ])
            @endfor
        </div>
    </div>
@elseif($allocations->isEmpty())
    <div class="page-sheet flex flex-col items-center justify-center p-12 text-center text-slate-600" style="min-height: 200mm;">
        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4 text-3xl">
            📭
        </div>
        <h2 class="text-lg font-bold text-slate-800">Belum Ada Data Kartu Peserta</h2>
        <p class="text-xs text-slate-500 mt-1 max-w-md">
            Database murid saat ini masih kosong. Silakan input atau paste nama murid di menu Peserta Siswa terlebih dahulu agar kartu ujian ter-generate otomatis.
        </p>
        <div class="mt-4 no-print flex items-center justify-center gap-2">
            <a href="{{ route('students') }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded text-xs font-semibold shadow">
                <span>+ Input Data Murid Sekarang</span>
            </a>
            <a href="{{ route('print.student-cards', ['side_mode' => 'back_master']) }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded text-xs font-semibold shadow">
                <span>Lihat Sisi Belakang (Jadwal)</span>
            </a>
        </div>
    </div>
@else
    @foreach($sheets as $pageIndex => $pageAllocations)
        @php
            $firstClassLabel = $pageAllocations->first()?->student?->class_name;
            $sheetNumberFront = $sideMode === 'duplex' ? ($pageIndex * 2) + 1 : $pageIndex + 1;
            $sheetNumberBack = ($pageIndex * 2) + 2;
        @endphp

        <!-- LABEL PREVIEW HALAMAN DEPAN (NON-PRINT) -->
        <div class="no-print max-w-[215mm] mx-auto mt-3 mb-1 px-1 flex items-center justify-between text-[11px] text-slate-300">
            <span class="font-bold uppercase tracking-wide text-white">
                Halaman {{ $sheetNumberFront }}: Sisi Depan (Kartu Peserta{{ $firstClassLabel ? ' - Kelas ' . $firstClassLabel : '' }})
            </span>
            <span>{{ $pageAllocations->count() }} kartu pada lembar ini</span>
        </div>

        <!-- HALAMAN DEPAN: KARTU PESERTA (GRID 3x3) -->
        <div class="page-sheet !p-[4mm_5mm]" style="font-family: Arial, Helvetica, sans-serif;">
            <!-- GRID 3 KOLOM x 3 BARIS (TOTAL 9 KARTU PER LEMBAR, PAS & BEBAS OVERFLOW) -->
            <div class="grid grid-cols-3 gap-2">
                @foreach($pageAllocations as $allocation)
                <!-- SATU KARTU PESERTA (UKURAN KOMPAK ~63mm x 86mm, PRESISI TANPA MEMBUAT HALAMAN BARU) -->
                <div class="card-item border-[1.5px] border-black p-1.5 bg-white text-black flex flex-col justify-between overflow-hidden shadow-2xs" style="height: 86mm; max-height: 86mm; box-sizing: border-box; break-inside: avoid; page-break-inside: avoid;">
                    <!-- 1. KOP KARTU PESERTA (TIDAK TERPOTONG & TERKUNCI PRESISI) -->
                    <div>
                        <div class="flex items-center pb-0.5 gap-1.5 min-w-0">
                            <!-- Logo Kiri -->
                            <div class="w-7 h-7 flex items-center justify-center shrink-0">
                                @if($school->card_logo_url)
                                    <img src="{{ asset($school->card_logo_url) }}" alt="Logo" class="max-h-7 max-w-7 object-contain">
                                @elseif($school->logo_left_url)
                                    <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-7 max-w-7 object-contain">
                                @else
                                    <div class="w-6 h-6 border border-black flex items-center justify-center text-[5pt] font-bold text-center">
                                        LOGO
                                    </div>
                                @endif
                            </div>

                            <!-- Teks Kop 4 Baris (Tengah, Terkunci di dalam batas kartu tanpa terpotong) -->
                            <div class="flex-1 min-w-0 text-center leading-tight">
                                <div class="font-extrabold text-[4.8pt] uppercase tracking-tight text-black leading-tight break-words">
                                    {{ $school->card_header_line_1 ?? 'KARTU PESERTA ASESMEN SUMATIF' }}
                                </div>
                                <div class="font-extrabold text-[4.8pt] uppercase tracking-tight text-black leading-tight break-words mt-0.5">
                                    {{ $school->card_header_line_2 ?? 'AKHIR SEMESTER GANJIL' }}
                                </div>
                                <div class="font-black text-[6.5pt] uppercase tracking-wide text-black leading-tight mt-0.5 break-words">
                                    {{ $school->card_school_name ?? $school->name }}
                                </div>
                                <div class="text-[3.8pt] text-slate-700 leading-tight truncate mt-0.5" title="{{ $school->card_school_address ?? $school->address }}">
                                    {{ $school->card_school_address ?? $school->address }}
                                </div>
                            </div>
                        </div>

                        <!-- Garis Pemisah Kop -->
                        <div class="border-b-[1.2px] border-black my-0.5"></div>

                        <!-- 2. DATA PESERTA (TABEL TERTATA RAPI) -->
                        <div class="mt-0.5 px-0.5">
                            <table class="w-full text-[6.5pt] font-bold text-black border-collapse">
                                <tr>
                                    <td class="w-14 py-0.5 text-slate-800 font-semibold text-[6pt]">No. Peserta</td>
                                    <td class="w-2 py-0.5 text-center font-bold">:</td>
                                    <td class="py-0.5 font-mono font-black text-[7.5pt] text-black">{{ $allocation->exam_number }}</td>
                                </tr>
                                <tr>
                                    <td class="w-14 py-0.5 text-slate-800 font-semibold text-[6pt]">Kelas</td>
                                    <td class="w-2 py-0.5 text-center font-bold">:</td>
                                    <td class="py-0.5 font-bold text-[6.5pt] text-black">{{ $allocation->student->class_name }}</td>
                                </tr>
                                <tr>
                                    <td class="w-14 py-0.5 text-slate-800 font-semibold text-[6pt]">Ruang</td>
                                    <td class="w-2 py-0.5 text-center font-bold">:</td>
                                    <td class="py-0.5 font-bold text-[6.5pt] text-black">Ruang {{ sprintf('%02d', (int) preg_replace('/[^0-9]/', '', $allocation->room->code) ?: 1) }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- 3. KOTAK NAMA PESERTA -->
                        <div class="my-0.5 border-[1.2px] border-black text-center bg-white">
                            <div class="border-b border-black text-[5pt] font-bold uppercase text-slate-800 py-0.5 bg-slate-50 leading-none">
                                Nama Peserta :
                            </div>
                            <div class="py-0.5 px-1 font-black text-[7pt] uppercase tracking-wide text-black line-clamp-1 leading-tight flex items-center justify-center min-h-[16px]" title="{{ $allocation->student->name }}">
                                {{ $allocation->student->name }}
                            </div>
                        </div>
                    </div>

                    <!-- 4. KOTAK PAS FOTO MENGISI SISA RUANG KOSONG SECARA PROPORSIONAL -->
                    <div class="flex-1 flex items-center justify-center pt-0.5 pb-0.5">
                        <div class="w-[30mm] h-[37mm] border-[1.2px] border-black flex items-center justify-center bg-slate-50 overflow-hidden shadow-2xs">
                            @if($allocation->student->photo_url)
                                <img src="{{ asset($allocation->student->photo_url) }}" alt="Foto Siswa" class="w-full h-full object-cover">
                            @else
                                <!-- Silhouette Pas Foto 3x4 Mengisi Bingkai Penuh Tanpa Ruang Kosong -->
                                <div class="w-full h-full flex flex-col items-center justify-end bg-gradient-to-b from-blue-50 to-blue-100">
                                    <svg class="w-full h-[92%] text-blue-500" viewBox="0 0 100 125" fill="currentColor">
                                        <ellipse cx="50" cy="38" rx="23" ry="28" fill="#3B82F6" stroke="#1D4ED8" stroke-width="2"/>
                                        <path d="M 8 125 C 8 78, 22 66, 50 66 C 78 66, 92 78, 92 125 Z" fill="#3B82F6" stroke="#1D4ED8" stroke-width="2"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        @if($sideMode === 'duplex')
            @php
                // Cerminkan kolom kiri-kanan per baris (3 -> 2 -> 1) agar saat dicetak bolak-balik (long-edge flip),
                // jadwal asesmen selalu tepat menempel di belakang kartu yang terisi (termasuk lembar akhir yang < 9 kartu).
                $countOnPage = $pageAllocations->count();
                $totalRows = (int) ceil($countOnPage / 3);
                $mirroredBackSlots = [];
                for ($row = 0; $row < $totalRows; $row++) {
                    for ($col = 2; $col >= 0; $col--) {
                        $frontIndex = ($row * 3) + $col;
                        $mirroredBackSlots[] = $frontIndex < $countOnPage;
                    }
                }
            @endphp

            <!-- LABEL PREVIEW HALAMAN BELAKANG (NON-PRINT) -->
            <div class="no-print max-w-[215mm] mx-auto mt-3 mb-1 px-1 flex items-center justify-between text-[11px] text-slate-300">
                <span class="font-bold uppercase tracking-wide text-sky-300">
                    Halaman {{ $sheetNumberBack }}: Sisi Belakang (Jadwal Asesmen - Pasangan Halaman {{ $sheetNumberFront }})
                </span>
                <span>{{ $countOnPage }} sisi belakang (mirror presisi duplex)</span>
            </div>

            <!-- HALAMAN BELAKANG: JADWAL ASESMEN (GRID 3x3 MIRRORED) -->
            <div class="page-sheet !p-[4mm_5mm]" style="font-family: Arial, Helvetica, sans-serif;">
                <div class="grid grid-cols-3 gap-2">
                    @foreach($mirroredBackSlots as $hasCard)
                        @if($hasCard)
                            @include('print.partials.student-card-back', [
                                'school' => $school,
                                'assessment' => $assessment,
                                'schedules' => $schedules ?? collect(),
                            ])
                        @else
                            <!-- Slot kosong presisi (mirror dari posisi kosong di sisi depan) -->
                            <div style="height: 86mm; max-height: 86mm; box-sizing: border-box;" aria-hidden="true"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
@endif
@endsection
