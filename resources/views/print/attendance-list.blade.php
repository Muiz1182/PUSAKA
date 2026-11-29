@extends('layouts.print')

@section('title', 'Cetak Daftar Hadir Pengawas Ruang')
@section('page-size', '215mm 330mm portrait')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '8mm 10mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm)')
@section('document-name', 'Daftar Hadir Pengawas - ' . $school->name)

@section('content')
@if($schedules->isEmpty())
    @php
        // State jika belum ada jadwal sesi: Tampilkan daftar umum seluruh pengawas
        $rows = $allProctors;
        $totalRows = max(20, $rows->count());
    @endphp
    <div class="page-sheet" style="font-family: Arial, Helvetica, sans-serif;">
        <!-- KOP RESMI SEKOLAH -->
        <div class="flex items-center pb-2 border-b-[2.5px] border-black">
            <div class="w-16 h-16 shrink-0 flex items-center justify-center mr-3">
                @if($school->logo_left_url)
                    <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                @else
                    <img src="{{ asset('images/pusaka-logo.png') }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                @endif
            </div>
            <div class="flex-1 text-center leading-snug">
                <h3 class="font-extrabold text-[9pt] uppercase tracking-wider text-black">
                    {{ $school->header_line_1 ?? 'PEMERINTAH KOTA PROBOLINGGO' }}
                </h3>
                <h4 class="font-extrabold text-[9pt] uppercase tracking-wider text-black">
                    {{ $school->header_line_2 ?? 'DINAS PENDIDIKAN DAN KEBUDAYAAN' }}
                </h4>
                <h2 class="font-black text-[12pt] uppercase tracking-wide text-black mt-0.5">
                    {{ $school->name }}
                </h2>
                <p class="text-[7.5pt] text-neutral-800 mt-0.5">
                    {{ $school->address }} Telepon {{ $school->phone }} {{ $school->regency }}
                </p>
            </div>
            @if($school->logo_right_url && $school->show_logo_right)
                <div class="w-16 h-16 shrink-0 flex items-center justify-center ml-3">
                    <img src="{{ asset($school->logo_right_url) }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                </div>
            @endif
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="text-center my-3">
            <h1 class="font-black text-[11.5pt] uppercase tracking-wider text-black">
                DAFTAR HADIR PENGAWAS RUANG ASESMEN
            </h1>
            <h2 class="font-extrabold text-[9.5pt] uppercase tracking-wide text-black mt-0.5">
                {{ $assessment->name }}
            </h2>
            <p class="font-bold text-[8.5pt] text-black">
                Tahun Pelajaran {{ $assessment->academic_year ?? '2026/2027' }}
            </p>
        </div>

        <!-- META INFORMASI KOSONG -->
        <div class="flex justify-between items-center text-[8.5pt] font-bold text-black mb-2 px-1">
            <div class="space-y-1">
                <div class="flex">
                    <span class="w-28">Hari, Tanggal</span>
                    <span class="w-3 text-center">:</span>
                    <span>....................................................................</span>
                </div>
                <div class="flex">
                    <span class="w-28">Mata Pelajaran</span>
                    <span class="w-3 text-center">:</span>
                    <span>....................................................................</span>
                </div>
            </div>
            <div class="space-y-1 text-right">
                <div class="flex justify-end">
                    <span class="w-24 text-left">Waktu</span>
                    <span class="w-3 text-center">:</span>
                    <span>....... : ....... s.d ....... : ....... WIB</span>
                </div>
            </div>
        </div>

        <!-- TABEL DAFTAR HADIR -->
        <table class="w-full border-collapse border-2 border-black text-[8pt]">
            <thead>
                <tr class="bg-slate-100 text-center font-black border-b-2 border-black">
                    <th class="border border-black py-1.5 w-10">No.</th>
                    <th class="border border-black py-1.5 px-3 text-left">Nama Guru / Pengawas</th>
                    <th class="border border-black py-1.5 w-36">NIP</th>
                    <th class="border border-black py-1.5 w-24">Ruang Tugas</th>
                    <th class="border border-black py-1.5 w-24">Waktu Hadir</th>
                    <th class="border border-black py-1.5 w-36">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                @for($i = 0; $i < $totalRows; $i++)
                @php $p = $rows->get($i); @endphp
                <tr class="border-b border-black h-[21px]">
                    <td class="border border-black text-center font-bold">{{ $i + 1 }}</td>
                    <td class="border border-black px-3 font-semibold uppercase">{{ $p?->name ?? '' }}</td>
                    <td class="border border-black text-center font-mono text-[7.5pt]">{{ $p?->nip ?? '-' }}</td>
                    <td class="border border-black text-center font-bold text-[7.5pt]">....................</td>
                    <td class="border border-black text-center text-slate-400 text-[7pt]">..... : ..... WIB</td>
                    <td class="border border-black px-2 align-middle text-[7pt]">
                        @if(($i + 1) % 2 == 1)
                            <div class="text-left font-medium">{{ $i + 1 }}. ..................</div>
                        @else
                            <div class="text-right font-medium pr-2">{{ $i + 1 }}. ..................</div>
                        @endif
                    </td>
                </tr>
                @endfor
            </tbody>
        </table>

        <!-- TANDA TANGAN PENGESAHAN -->
        <div class="flex justify-between items-start pt-5 text-[8.5pt] avoid-break">
            <div class="text-left w-64 leading-tight">
                <p>Mengetahui,</p>
                <p class="font-bold">Kepala {{ $school->name }}</p>
                <div class="h-12"></div>
                <p class="font-black underline text-black">{{ $school->principal_name }}</p>
                <p class="font-mono text-[7.5pt]">NIP. {{ $school->principal_nip }}</p>
            </div>
            <div class="text-left w-64 leading-tight">
                <p>{{ $school->regency }}, {{ now()->translatedFormat('d F Y') }}</p>
                <p class="font-bold">Ketua Panitia Asesmen</p>
                <div class="h-12"></div>
                <p class="font-black underline text-black">{{ $school->committee_leader_name }}</p>
                <p class="font-mono text-[7.5pt]">NIP. {{ $school->committee_leader_nip }}</p>
            </div>
        </div>
    </div>
@else
    @foreach($schedules as $schedule)
    @php
        // Ambil penugasan pada sesi ini, terurut nomor ruang
        $assignments = $schedule->assignments->sortBy(function($a) {
            $num = (int) preg_replace('/[^0-9]/', '', $a->room?->code ?? '') ?: 99;
            return $num;
        })->values();

        $rowCount = max(23, $assignments->count());
    @endphp

    <div class="page-sheet {{ !$loop->last ? 'page-break' : '' }}" style="font-family: Arial, Helvetica, sans-serif;">
        <!-- KOP RESMI SEKOLAH -->
        <div class="flex items-center pb-2 border-b-[2.5px] border-black">
            <div class="w-16 h-16 shrink-0 flex items-center justify-center mr-3">
                @if($school->logo_left_url)
                    <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                @else
                    <img src="{{ asset('images/pusaka-logo.png') }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                @endif
            </div>
            <div class="flex-1 text-center leading-snug">
                <h3 class="font-extrabold text-[9pt] uppercase tracking-wider text-black">
                    {{ $school->header_line_1 ?? 'PEMERINTAH KOTA PROBOLINGGO' }}
                </h3>
                <h4 class="font-extrabold text-[9pt] uppercase tracking-wider text-black">
                    {{ $school->header_line_2 ?? 'DINAS PENDIDIKAN DAN KEBUDAYAAN' }}
                </h4>
                <h2 class="font-black text-[12pt] uppercase tracking-wide text-black mt-0.5">
                    {{ $school->name }}
                </h2>
                <p class="text-[7.5pt] text-neutral-800 mt-0.5">
                    {{ $school->address }} Telepon {{ $school->phone }} {{ $school->regency }}
                </p>
            </div>
            @if($school->logo_right_url && $school->show_logo_right)
                <div class="w-16 h-16 shrink-0 flex items-center justify-center ml-3">
                    <img src="{{ asset($school->logo_right_url) }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                </div>
            @endif
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="text-center my-2.5">
            <h1 class="font-black text-[11.5pt] uppercase tracking-wider text-black">
                DAFTAR HADIR PENGAWAS RUANG ASESMEN
            </h1>
            <h2 class="font-extrabold text-[9.5pt] uppercase tracking-wide text-black mt-0.5">
                {{ $assessment->name }}
            </h2>
            <p class="font-bold text-[8.5pt] text-black">
                Tahun Pelajaran {{ $assessment->academic_year ?? '2026/2027' }}
            </p>
        </div>

        <!-- META INFORMASI SESI UJIAN (LENGKAP: HARI, TANGGAL, SESI, WAKTU, MAPEL) -->
        <div class="flex justify-between items-center text-[8.5pt] font-bold text-black mb-2 px-1">
            <div class="space-y-0.5">
                <div class="flex">
                    <span class="w-28 text-slate-800">Hari, Tanggal</span>
                    <span class="w-3 text-center">:</span>
                    <span class="font-black">{{ $schedule->exam_date ? \Carbon\Carbon::parse($schedule->exam_date)->translatedFormat('l, d F Y') : '-' }}</span>
                </div>
                <div class="flex">
                    <span class="w-28 text-slate-800">Mata Pelajaran</span>
                    <span class="w-3 text-center">:</span>
                    <span class="font-black text-black">{{ $schedule->subject_name ?? '-' }}</span>
                </div>
            </div>
            <div class="space-y-0.5 text-right">
                <div class="flex justify-end">
                    <span class="w-20 text-left text-slate-800">Waktu</span>
                    <span class="w-3 text-center">:</span>
                    <span class="font-bold">{{ $schedule->time_start }} – {{ $schedule->time_end }} WIB</span>
                </div>
            </div>
        </div>

        <!-- TABEL DAFTAR HADIR PENGAWAS (SESUAI DISTRIBUSI RUANG 01 S.D RUANG 23) -->
        <table class="w-full border-collapse border-2 border-black text-[8pt]">
            <thead>
                <tr class="bg-slate-100 text-center font-black border-b-2 border-black">
                    <th class="border border-black py-1 w-9">No.</th>
                    <th class="border border-black py-1 px-2.5 text-left">Nama Guru / Pengawas</th>
                    <th class="border border-black py-1 w-36">NIP</th>
                    <th class="border border-black py-1 w-24">Ruang Tugas</th>
                    <th class="border border-black py-1 w-24">Waktu Hadir</th>
                    <th class="border border-black py-1 w-36">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                @for($i = 0; $i < $rowCount; $i++)
                @php
                    $assign = $assignments->get($i);
                    $roomObj = $assign ? $assign->room : ($rooms->get($i));
                    $proctorObj = $assign ? $assign->proctor : null;
                @endphp
                <tr class="border-b border-black h-[20.5px]">
                    <td class="border border-black text-center font-bold">{{ $i + 1 }}</td>
                    <td class="border border-black px-2.5 font-semibold uppercase">
                        {{ $proctorObj ? $proctorObj->name : ($assign ? 'Belum Ditugaskan' : '') }}
                    </td>
                    <td class="border border-black text-center font-mono text-[7.5pt]">
                        {{ $proctorObj && !empty($proctorObj->nip) ? $proctorObj->nip : '-' }}
                    </td>
                    <td class="border border-black text-center font-black text-[7.5pt] bg-slate-50/50">
                        {{ $roomObj ? ($roomObj->name ?: $roomObj->code) : sprintf('Ruang %02d', $i + 1) }}
                    </td>
                    <td class="border border-black text-center text-slate-400 text-[6.5pt]">
                        ..... : ..... WIB
                    </td>
                    <td class="border border-black px-2 align-middle text-[7pt]">
                        @if(($i + 1) % 2 == 1)
                            <div class="text-left font-medium">{{ $i + 1 }}. ..................</div>
                        @else
                            <div class="text-right font-medium pr-2">{{ $i + 1 }}. ..................</div>
                        @endif
                    </td>
                </tr>
                @endfor
            </tbody>
        </table>

        <!-- LEMBAR TANDA TANGAN PENGESAHAN KEPALA SEKOLAH & KETUA PANITIA -->
        <div class="flex justify-between items-start pt-4 text-[8pt] avoid-break">
            <div class="text-left w-64 leading-tight">
                <p>Mengetahui,</p>
                <p class="font-bold">Kepala {{ $school->name }}</p>
                <div class="h-11"></div>
                <p class="font-black underline text-black">{{ $school->principal_name }}</p>
                <p class="font-mono text-[7.5pt]">NIP. {{ $school->principal_nip }}</p>
            </div>
            <div class="text-left w-64 leading-tight">
                <p>{{ $school->regency }}, {{ $schedule->exam_date ? \Carbon\Carbon::parse($schedule->exam_date)->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}</p>
                <p class="font-bold">Ketua Panitia Asesmen</p>
                <div class="h-11"></div>
                <p class="font-black underline text-black">{{ $school->committee_leader_name }}</p>
                <p class="font-mono text-[7.5pt]">NIP. {{ $school->committee_leader_nip }}</p>
            </div>
        </div>
    </div>
    @endforeach
@endif
@endsection
