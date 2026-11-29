@extends('layouts.print')

@section('title', 'Cetak Matriks Jadwal Pengawas Ujian')
@section('page-size', '330mm 215mm landscape')
@section('page-orientation', 'landscape')
@section('page-paper', 'F4')
@section('page-margin', '5mm 7mm')
@section('document-name', 'Matriks Jadwal Pengawas - ' . $school->name)

@section('content')
<div class="page-sheet page-sheet-landscape" style="width: 330mm; min-height: 215mm; font-family: Arial, Helvetica, sans-serif;">
    <x-print-header 
        :school="$school" 
        :assessment="$assessment" 
        title="MATRIKS JADWAL PENGAWASAN ASESMEN SUMATIF"
        :subTitle="'TAHUN AJARAN ' . $assessment->academic_year . ' (SEMESTER ' . strtoupper($assessment->semester) . ')'"
    />

    @if($schedules->isEmpty() || $rooms->isEmpty())
        <div class="border border-black p-12 text-center text-slate-600 my-4 bg-slate-50">
            <div class="text-3xl mb-2">📋</div>
            <h3 class="font-bold text-slate-800 text-sm">Matriks Jadwal Pengawas Belum Tersedia</h3>
            <p class="text-xs text-slate-500 mt-1">
                Silakan buat jadwal sesi ujian dan lakukan rolling pengawas pada menu Jadwal & Pengawas.
            </p>
            <div class="mt-4 no-print">
                <a href="{{ route('proctors') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded text-xs font-semibold shadow">
                    Buka Menu Jadwal & Pengawas
                </a>
            </div>
        </div>
    @else
        <!-- Tabel Matriks Jadwal Pengawas (Format F4 Landscape 23 Ruangan) -->
        <table class="w-full text-[7.5pt] border-collapse border border-black mb-3">
            <thead>
                <tr class="bg-slate-200 text-black text-center font-bold">
                    <th class="border border-black py-1.5 w-7" rowspan="2">No</th>
                    <th class="border border-black py-1.5 w-24" rowspan="2">Hari / Tanggal</th>
                    <th class="border border-black py-1.5 w-20" rowspan="2">Waktu</th>
                    <th class="border border-black py-1.5 text-left px-2" rowspan="2">Mata Pelajaran</th>
                    <th class="border border-black py-1 text-center" colspan="{{ $rooms->count() }}">Ruangan Ujian & Kode Pengawas Bertugas</th>
                </tr>
                <tr class="bg-slate-100 text-black text-center font-bold text-[7pt]">
                    @foreach($rooms as $room)
                        <th class="border border-black py-1 px-0.5 text-center">{{ $room->code }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $schedule)
                <tr class="text-black">
                    <td class="border border-black text-center font-semibold py-1.5">{{ $loop->iteration }}</td>
                    <td class="border border-black text-center font-medium leading-tight">
                        {{ $schedule->exam_date?->translatedFormat('d/m/Y') }}<br>
                        <span class="text-[6.5pt] text-slate-600">({{ $schedule->exam_date?->translatedFormat('l') }})</span>
                    </td>
                    <td class="border border-black text-center font-mono text-[7pt] whitespace-nowrap px-1">
                        {{ $schedule->time_start }}–{{ $schedule->time_end }}
                    </td>
                    <td class="border border-black px-2 font-bold">{{ $schedule->subject_name }}</td>
                    
                    @foreach($rooms as $room)
                        @php
                            $assignment = $schedule->assignments()->where('room_id', $room->id)->first();
                        @endphp
                        <td class="border border-black p-0.5 text-center align-middle font-mono font-black text-[8.5pt]">
                            @if($assignment && $assignment->proctor)
                                {{ $assignment->proctor->code ?? '-' }}
                            @else
                                <span class="text-slate-300 font-normal">-</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- TABEL LEGENDA / KETERANGAN KODE PENGAWAS (URUT SECARA VERTIKAL KOLOM 1 -> KOLOM 2 -> KOLOM 3) -->
        @if(isset($proctors) && $proctors->isNotEmpty())
        @php
            // Urutkan proctor berdasarkan nomor kode (1, 2, 3... 27)
            $sortedProctors = $proctors->sortBy(function($p) {
                $num = preg_replace('/[^0-9]/', '', (string)($p->code ?? ''));
                return $num !== '' ? (int)$num : 9999;
            })->values();

            // Bagi rata ke 3 kolom secara vertikal ke bawah (Col 1: 01-09, Col 2: 10-18, Col 3: 19-27)
            $totalCount = $sortedProctors->count();
            $perCol = (int) ceil($totalCount / 3);
            $columns = $sortedProctors->chunk($perCol);
        @endphp
        <div class="mt-2 mb-2 border border-black p-2 bg-white">
            <div class="font-bold text-[8pt] uppercase tracking-wider border-b border-black pb-1 mb-1.5 flex items-center justify-between">
                <span>DAFTAR KODE PENGAWAS RUANG UJIAN</span>
                <span class="text-[7pt] font-normal italic">* Angka di dalam kolom ruangan di atas menunjukkan Kode Pengawas yang bertugas</span>
            </div>
            <div class="grid grid-cols-3 gap-x-6 text-[7.5pt]">
                @foreach($columns as $colProctors)
                <div class="flex flex-col space-y-1">
                    @foreach($colProctors as $p)
                    @php
                        $displayNip = $p->nip;
                        if (!empty($displayNip) && stripos($displayNip, 'E+') !== false) {
                            $displayNip = sprintf('%.0f', (float)$displayNip);
                        }
                    @endphp
                    <div class="flex items-center space-x-1.5 py-0.5 border-b border-slate-200">
                        <span class="font-mono font-black text-black bg-slate-100 border border-slate-400 px-1 py-0.2 rounded w-6 text-center shrink-0 text-[7pt]">
                            {{ $p->code }}
                        </span>
                        <span class="font-bold text-black truncate flex-1" title="{{ $p->name }}">
                            {{ $p->name }}
                        </span>
                        <span class="font-mono text-[6.5pt] text-slate-600 shrink-0">
                            {{ !empty($displayNip) && $displayNip !== '-' ? 'NIP. ' . $displayNip : 'NIP. -' }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endif

    <!-- Tanda Tangan Penanggung Jawab -->
    <div class="flex justify-between items-end mt-3 px-6 text-[8pt] text-black">
        <div class="text-center w-60">
            <p>Mengetahui,</p>
            <p class="font-bold uppercase">Kepala Sekolah</p>
            <div class="h-14"></div>
            <p class="font-bold underline">{{ $school->principal_name }}</p>
            <p class="font-mono text-[7pt]">NIP. {{ $school->principal_nip }}</p>
        </div>
        <div class="text-center w-60">
            <p>{{ $school->regency }}, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="font-bold uppercase">Ketua Panitia Asesmen</p>
            <div class="h-14"></div>
            <p class="font-bold underline">{{ $school->committee_leader_name }}</p>
            <p class="font-mono text-[7pt]">NIP. {{ $school->committee_leader_nip }}</p>
        </div>
    </div>
</div>
@endsection
