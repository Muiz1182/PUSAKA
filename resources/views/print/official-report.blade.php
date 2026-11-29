@extends('layouts.print')

@section('title', 'Cetak Berita Acara & Daftar Hadir Peserta')
@section('page-size', '330mm 215mm landscape')
@section('page-orientation', 'landscape')
@section('page-paper', 'F4')
@section('page-margin', '5mm 7mm')
@section('page-info', 'Kertas: F4 / Folio Landscape (330 x 215 mm) - 2 in 1')
@section('document-name', 'Berita Acara & Daftar Hadir - ' . $school->name)

@section('content')
@php
    $terbilang = [
        1 => 'Satu', 2 => 'Dua', 3 => 'Tiga', 4 => 'Empat', 5 => 'Lima',
        6 => 'Enam', 7 => 'Tujuh', 8 => 'Delapan', 9 => 'Sembilan', 10 => 'Sepuluh',
        11 => 'Sebelas', 12 => 'Dua Belas', 13 => 'Tiga Belas', 14 => 'Empat Belas', 15 => 'Lima Belas',
        16 => 'Enam Belas', 17 => 'Tujuh Belas', 18 => 'Delapan Belas', 19 => 'Sembilan Belas', 20 => 'Dua Puluh',
        21 => 'Dua Puluh Satu', 22 => 'Dua Puluh Dua', 23 => 'Dua Puluh Tiga', 24 => 'Dua Puluh Empat', 25 => 'Dua Puluh Lima'
    ];

    $getLevelWeight = function ($className) {
        $cn = strtoupper(trim((string)$className));
        if (str_starts_with($cn, 'IX') || preg_match('/\bIX\b/i', $cn) || str_starts_with($cn, '9')) return 9;
        if (str_starts_with($cn, 'VIII') || preg_match('/\bVIII\b/i', $cn) || str_starts_with($cn, '8')) return 8;
        if (str_starts_with($cn, 'VII') || preg_match('/\bVII\b/i', $cn) || str_starts_with($cn, '7')) return 7;
        return 10;
    };
@endphp

@foreach($rooms as $room)
@php
    $roomAllocs = $room->seatAllocations()
        ->where('assessment_id', $assessment->id)
        ->with('student')
        ->orderBy('seat_number')
        ->get();

    $assignedProctor = $schedule ? $schedule->assignments()->where('room_id', $room->id)->first()?->proctor : null;
    $roomNum = (int) preg_replace('/[^0-9]/', '', $room->code) ?: 1;
    $roomText = $roomNum . ' (' . ($terbilang[$roomNum] ?? (string)$roomNum) . ')';

    // Kelompokkan siswa di ruangan ini per kelas (sehingga 1 ruang = 2 lembar Berita Acara & Absen per kelas)
    $byClass = $roomAllocs->groupBy(function($item) {
        return $item->student->class_name;
    })->sort(function ($a, $b) use ($getLevelWeight) {
        $classA = $a->first()->student->class_name ?? '';
        $classB = $b->first()->student->class_name ?? '';
        $wA = $getLevelWeight($classA);
        $wB = $getLevelWeight($classB);
        if ($wA !== $wB) return $wA <=> $wB;
        return strcmp($classA, $classB);
    });
@endphp

@foreach($byClass as $className => $allocations)
@php
    // Urutkan siswa dalam kelas ini berdasarkan NIS
    $classStudents = $allocations->sortBy(fn($a) => $a->student->nis)->values();
    $totalRows = max(18, $classStudents->count());
@endphp

<div class="page-sheet page-sheet-landscape {{ (!$loop->parent->last || !$loop->last) ? 'page-break' : '' }}" style="font-family: 'Times New Roman', Times, serif;">
    <!-- 2-IN-1 GRID: KIRI BERITA ACARA, KANAN DAFTAR HADIR PESERTA (PER KELAS PER RUANG) -->
    <div class="grid grid-cols-2 gap-7 h-full">

        <!-- ======================= SISI KIRI: BERITA ACARA ======================= -->
        <div class="flex flex-col justify-between pr-2 text-black leading-tight text-[8.5pt]">
            <div>
                <!-- 1. KOP SURAT BERITA ACARA -->
                <div class="flex items-center pb-1">
                    <div class="w-12 h-12 shrink-0 flex items-center justify-center mr-2.5">
                        @if($school->logo_left_url)
                            <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-12 max-w-12 object-contain">
                        @else
                            <img src="{{ asset('images/pusaka-logo.png') }}" alt="Logo" class="max-h-12 max-w-12 object-contain">
                        @endif
                    </div>
                    <div class="flex-1 text-center leading-snug">
                        <div class="font-extrabold text-[8.5pt] uppercase tracking-wider">
                            {{ $school->header_line_1 ?? 'PEMERINTAH KOTA PROBOLINGGO' }}
                        </div>
                        <div class="font-extrabold text-[8.5pt] uppercase tracking-wider">
                            {{ $school->header_line_2 ?? 'DINAS PENDIDIKAN DAN KEBUDAYAAN' }}
                        </div>
                        <div class="font-black text-[10pt] uppercase tracking-wider">
                            {{ $school->name }}
                        </div>
                        <div class="text-[7pt] text-neutral-800">
                            {{ $school->address }} Telepon {{ $school->phone }} {{ $school->regency }}
                        </div>
                    </div>
                </div>
                <div class="border-b-[1.5px] border-black my-1"></div>

                <!-- 2. JUDUL BERITA ACARA -->
                <div class="text-center my-1.5">
                    <h1 class="font-black text-[9.5pt] uppercase tracking-wide">
                        BERITA ACARA ASESMEN SUMATIF AKHIR SEMESTER GANJIL
                    </h1>
                    <h2 class="font-bold text-[8.5pt] uppercase tracking-wide">
                        TAHUN PELAJARAN {{ $assessment->academic_year ?? '2025-2026' }}
                    </h2>
                </div>

                <!-- 3. NASKAH BERITA ACARA -->
                <div class="mt-2 space-y-1.5 leading-snug text-[8pt]">
                    <p>
                        Pada hari ini ........................tanggal...........................bulan............................tahun........................
                    </p>

                    <div class="flex items-start">
                        <span class="w-4 shrink-0 font-bold">a.</span>
                        <div class="flex-1">
                            <p>
                                Telah diselenggarakan Asesmen Sumatif Akhir Semester Ganjil dari pukul..................Sampai pukul ....................
                            </p>

                            <div class="mt-1 space-y-0.5">
                                <div class="flex">
                                    <span class="w-28 tracking-widest shrink-0">D i</span>
                                    <span class="w-3 text-center shrink-0">:</span>
                                    <span>{{ $school->name }}</span>
                                </div>
                                <div class="flex">
                                    <span class="w-28 tracking-widest shrink-0">R u a n g</span>
                                    <span class="w-3 text-center shrink-0">:</span>
                                    <span class="font-bold">{{ $roomText }}</span>
                                </div>
                                <div class="flex">
                                    <span class="w-28 tracking-widest shrink-0">A l a m a t</span>
                                    <span class="w-3 text-center shrink-0">:</span>
                                    <span>{{ $school->address }} Telp. {{ $school->phone }} {{ $school->regency }}</span>
                                </div>
                                <div class="flex">
                                    <span class="w-28 shrink-0">Jumlah peserta</span>
                                    <span class="w-3 text-center shrink-0">:</span>
                                    <span>...................................................................................................</span>
                                </div>
                                <div class="flex">
                                    <span class="w-28 shrink-0">Seharusnya</span>
                                    <span class="w-3 text-center shrink-0">:</span>
                                    <span>{{ $classStudents->count() > 0 ? $classStudents->count() . ' orang (Kelas ' . $className . ')' : '...................................................................................................' }}</span>
                                </div>
                                <div class="flex items-start">
                                    <span class="w-28 shrink-0">Yang hadir</span>
                                    <span class="w-3 text-center shrink-0">:</span>
                                    <div class="flex-1">
                                        <p>....................orang yakni nomor absen: ...........................................</p>
                                        <p class="mt-0.5">...................................................................................................</p>
                                    </div>
                                </div>
                                <div class="flex items-start pt-0.5">
                                    <span class="w-28 shrink-0">yang tidak hadir</span>
                                    <span class="w-3 text-center shrink-0">:</span>
                                    <div class="flex-1">
                                        <p>....................orang yakni nomor absen : ..........................................</p>
                                        <p class="mt-0.5">...................................................................................................</p>
                                        <p class="mt-0.5">...................................................................................................</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start pt-1">
                        <span class="w-4 shrink-0 font-bold">b.</span>
                        <div class="flex-1">
                            <p>Catatan selama pelaksanaan Asesmen Sumatif Akhir Semester Ganjil</p>
                            <p class="mt-1">.......................................................................................................................................</p>
                            <p class="mt-1">.......................................................................................................................................</p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <p>Berita Acara ini dibuat dengan sesungguhnya.</p>
                        <p>Yang membuat Berita Acara</p>
                    </div>
                </div>
            </div>

            <!-- 4. TANDA TANGAN PENGAWAS (BERITA ACARA) -->
            <div class="flex justify-end pt-3">
                <div class="w-56 text-[8pt]">
                    <p class="font-bold mb-1.5">Pengawas I</p>
                    <div class="space-y-1">
                        <div class="flex">
                            <span class="w-20 shrink-0">Tanda Tangan</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span>..................................................</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 tracking-wider shrink-0">N a m a</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span class="font-semibold underline">{{ $assignedProctor?->name ?? '..................................................' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 tracking-wider shrink-0">N I P</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span>{{ $assignedProctor?->nip ?? '..................................................' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= SISI KANAN: DAFTAR HADIR PESERTA ======================= -->
        <div class="flex flex-col justify-between pl-2 border-l border-neutral-300 text-black leading-tight text-[8.5pt]">
            <div>
                <!-- 1. KOP SURAT DAFTAR HADIR -->
                <div class="flex items-center pb-1">
                    <div class="w-12 h-12 shrink-0 flex items-center justify-center mr-2.5">
                        @if($school->logo_left_url)
                            <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-12 max-w-12 object-contain">
                        @else
                            <img src="{{ asset('images/pusaka-logo.png') }}" alt="Logo" class="max-h-12 max-w-12 object-contain">
                        @endif
                    </div>
                    <div class="flex-1 text-center leading-snug">
                        <div class="font-extrabold text-[8.5pt] uppercase tracking-wider">
                            {{ $school->header_line_1 ?? 'PEMERINTAH KOTA PROBOLINGGO' }}
                        </div>
                        <div class="font-extrabold text-[8.5pt] uppercase tracking-wider">
                            {{ $school->header_line_2 ?? 'DINAS PENDIDIKAN DAN KEBUDAYAAN' }}
                        </div>
                        <div class="font-black text-[10pt] uppercase tracking-wider">
                            {{ $school->name }}
                        </div>
                        <div class="text-[7pt] text-neutral-800">
                            {{ $school->address }} Telepon {{ $school->phone }} {{ $school->regency }}
                        </div>
                    </div>
                </div>
                <div class="border-b-[1.5px] border-black my-1"></div>

                <!-- 2. JUDUL DAFTAR HADIR -->
                <div class="text-center my-1.5">
                    <h1 class="font-black text-[9.5pt] uppercase tracking-wide">
                        DAFTAR HADIR PESERTA ASESMEN SUMATIF AKHIR SEMESTER GANJIL
                    </h1>
                    <h2 class="font-bold text-[8.5pt] uppercase tracking-wide">
                        TAHUN PELAJARAN {{ $assessment->academic_year ?? '2025 - 2026' }}
                    </h2>
                </div>

                <!-- 3. META INFO DAFTAR HADIR (2 KOLOM KIRI-KANAN) -->
                <div class="grid grid-cols-2 gap-4 text-[7.5pt] text-black mb-1.5">
                    <!-- Kolom Kiri -->
                    <div class="space-y-0.5">
                        <div class="flex">
                            <span class="w-20 shrink-0">Nama Sekolah</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span class="font-semibold">{{ $school->name }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 tracking-wider shrink-0">R u a n g</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span class="font-bold">{{ $roomText }}</span>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="space-y-0.5">
                        <div class="flex">
                            <span class="w-20 shrink-0">Mata pelajaran</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span>{{ $schedule?->subject_name ?? '....................................' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 shrink-0">Kelas</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span class="font-bold text-black">{{ $className }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 shrink-0">Tanggal</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span>{{ $schedule?->exam_date?->translatedFormat('d F Y') ?? '....................................' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 shrink-0">Pukul</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span>{{ $schedule ? ($schedule->time_start . ' - ' . $schedule->time_end . ' WIB') : '....................................' }}</span>
                        </div>
                    </div>
                </div>

                <!-- 4. TABEL DAFTAR HADIR PESERTA (18-20 BARIS SESUAI CONTOH GAMBAR) -->
                <table class="w-full border-collapse border border-black text-[7.5pt]">
                    <thead>
                        <tr class="border-b border-black text-center font-bold">
                            <th class="border-r border-black py-0.5 w-10">Nomor<br>Urut</th>
                            <th class="border-r border-black py-0.5 px-2">Nama Peserta</th>
                            <th class="py-0.5 w-36">Tanda Tangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 1; $i <= $totalRows; $i++)
                        @php
                            $alloc = $classStudents->get($i - 1);
                        @endphp
                        <tr class="border-b border-black h-[18px]">
                            <td class="border-r border-black text-center font-medium">
                                {{ $i }}
                            </td>
                            <td class="border-r border-black px-2 overflow-hidden text-ellipsis whitespace-nowrap">
                                @if($alloc)
                                    <span class="font-semibold uppercase">{{ $alloc->student->name }}</span>
                                @else
                                    <span class="text-neutral-400">.......................................................................</span>
                                @endif
                            </td>
                            <td class="px-2 align-middle text-[7pt]">
                                @if($i % 2 == 1)
                                    <div class="text-left font-medium">{{ $i }}. .........</div>
                                @else
                                    <div class="text-center font-medium pl-6">{{ $i }}. .........</div>
                                @endif
                            </td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <!-- 5. TANDA TANGAN PENGAWAS (DAFTAR HADIR) -->
            <div class="flex justify-end pt-2">
                <div class="w-56 text-[8pt]">
                    <p class="font-bold mb-1.5">Pengawas I</p>
                    <div class="space-y-1">
                        <div class="flex">
                            <span class="w-20 shrink-0">Tanda Tangan</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span>..................................................</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 tracking-wider shrink-0">N a m a</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span class="font-semibold underline">{{ $assignedProctor?->name ?? '..................................................' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-20 tracking-wider shrink-0">N I P</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span>{{ $assignedProctor?->nip ?? '..................................................' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endforeach
@endforeach
@endsection
