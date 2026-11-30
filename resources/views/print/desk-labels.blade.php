@extends('layouts.print')

@section('title', 'Cetak Label Nomor Meja')
@section('page-size', '215mm 330mm')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '5mm 6mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm)')
@section('document-name', 'Label Nomor Meja Peserta - ' . ($school->label_school_name ?? $school->name))

@section('content')
<!-- TOOLBAR OPSI TAB CETAK (NON-PRINT) -->
<div class="no-print max-w-4xl mx-auto my-3 bg-slate-900 text-white p-3 rounded-xl border border-slate-800 shadow-xl flex flex-wrap items-center justify-between gap-3 text-xs">
    <div class="flex items-center space-x-1.5 bg-slate-800 p-1 rounded-lg border border-slate-700">
        <a href="{{ route('print.desk-numbers') }}" class="px-2.5 py-1 text-slate-300 hover:text-white hover:bg-slate-700/60 font-medium rounded transition flex items-center space-x-1">
            <span>🏷️</span>
            <span>Nomor Meja Saja (Angka Besar)</span>
        </a>
        <span class="px-2.5 py-1 bg-blue-600 text-white font-bold rounded shadow-xs flex items-center space-x-1">
            <span>👤</span>
            <span>Label Meja Peserta (Lengkap)</span>
        </span>
    </div>

    <div class="text-slate-400 text-xs">
        Format lengkap memuat nama siswa, NIS, nomor peserta, dan pengesahan.
    </div>
</div>

@php
    $totalAllocations = $rooms->sum(fn($r) => $r->seatAllocations()->where('assessment_id', $assessment->id)->count());
@endphp

@if($totalAllocations === 0)
    <div class="page-sheet flex flex-col items-center justify-center p-12 text-center text-slate-600" style="min-height: 200mm;">
        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4 text-3xl">
            🏷️
        </div>
        <h2 class="text-lg font-bold text-slate-800">Belum Ada Data Label Meja</h2>
        <p class="text-xs text-slate-500 mt-1 max-w-md">
            Label nomor meja akan otomatis dibuat setelah Anda memasukkan data murid di menu Peserta Siswa.
        </p>
        <div class="mt-4 no-print">
            <a href="{{ route('students') }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded text-xs font-semibold shadow">
                <span>+ Input Data Murid Sekarang</span>
            </a>
        </div>
    </div>
@else
    @foreach($rooms as $room)
    @php
        $allocations = $room->seatAllocations()->where('assessment_id', $assessment->id)->orderBy('seat_number')->get();
        $chunks = $allocations->chunk(4); // 4 label meja per lembar A4 portrait
    @endphp

    @foreach($chunks as $pageIndex => $pageAllocations)
    <div class="page-sheet {{ (!$loop->last || !$loop->parent->last) ? 'page-break' : '' }}">
        <div class="text-center mb-3 no-print border-b border-slate-300 pb-2">
            <span class="text-xs font-bold uppercase text-slate-700">Label Nomor Meja Peserta &bull; {{ $room->code }} ({{ $room->name }})</span>
        </div>

        <div class="grid grid-cols-2 gap-4 p-1">
            @foreach($pageAllocations as $alloc)
            <!-- LABEL MEJA SESUAI GAMBAR CONTOH -->
            <div class="border-2 border-black p-3 bg-white text-black flex flex-col justify-between" style="min-height: 88mm; max-height: 92mm;">
                <!-- 1. KOP LABEL NOMOR MEJA -->
                <div>
                    <div class="flex items-center pb-1">
                        <!-- Logo Kiri -->
                        <div class="w-14 h-14 flex items-center justify-center shrink-0 pr-1.5">
                            @if($school->label_logo_url)
                                <img src="{{ asset($school->label_logo_url) }}" alt="Logo" class="max-h-14 max-w-14 object-contain">
                            @elseif($school->card_logo_url)
                                <img src="{{ asset($school->card_logo_url) }}" alt="Logo" class="max-h-14 max-w-14 object-contain">
                            @elseif($school->logo_left_url)
                                <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-14 max-w-14 object-contain">
                            @else
                                <div class="w-12 h-12 border border-black flex items-center justify-center text-[7pt] font-bold text-center">
                                    LOGO
                                </div>
                            @endif
                        </div>

                        <!-- Teks Kop 4 Baris (Tengah) -->
                        <div class="flex-1 text-center leading-tight">
                            <div class="font-extrabold text-[9.5pt] uppercase tracking-wide text-black">
                                {{ $school->label_header_line_1 ?? 'NOMOR MEJA' }}
                            </div>
                            <div class="font-bold text-[8.5pt] uppercase tracking-tight text-black mt-0.5">
                                {{ $school->label_header_line_2 ?? 'SUMATIF AKHIR SEMESTER GANJIL' }}
                            </div>
                            <div class="font-black text-[10pt] uppercase tracking-wide text-black mt-0.5">
                                {{ $school->label_school_name ?? $school->name }}
                            </div>
                            <div class="text-[7.5pt] text-slate-800 mt-0.5">
                                {{ $school->label_school_address ?? $school->address }}
                            </div>
                        </div>
                    </div>

                    <!-- Garis Tebal Pemisah Kop -->
                    <div class="border-b-[2.5px] border-black my-1"></div>

                    <!-- 2. DATA IDENTITAS MEJA PESERTA -->
                    <div class="space-y-1.5 text-[8.5pt] font-bold text-black px-0.5">
                        <div class="flex items-center">
                            <span class="w-28 shrink-0">Nomor Peserta</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span class="font-mono font-black text-[9pt]">{{ $alloc->exam_number }}</span>
                        </div>

                        <div class="flex items-center">
                            <span class="w-28 shrink-0">Nama Peserta</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <div class="flex-1 border-2 border-black py-0.5 px-2 text-center font-black uppercase text-[8.5pt] truncate bg-white" title="{{ $alloc->student->name }}">
                                {{ $alloc->student->name }}
                            </div>
                        </div>

                        <div class="flex items-center">
                            <span class="w-28 shrink-0">Kelas / Ruang</span>
                            <span class="w-3 text-center shrink-0">:</span>
                            <span class="font-bold">{{ $alloc->student->class_name }}/ {{ (int) preg_replace('/[^0-9]/', '', $room->code) ?: $room->code }}</span>
                        </div>
                    </div>
                </div>

                <!-- 3. TANDA TANGAN & PENGESAHAN KEPALA SEKOLAH -->
                <div class="flex justify-end pt-1">
                    <div class="text-center text-[7pt] relative w-44 leading-tight">
                        <p class="font-medium text-slate-800">{{ $school->label_city_date ?? ($school->regency . ', ' . now()->translatedFormat('d F Y')) }}</p>
                        <p class="font-bold text-black">{{ $school->label_signer_title ?? ('Kepala ' . ($school->label_school_name ?? $school->name)) }}</p>
                        
                        <!-- Space TTD & Stempel Overlay -->
                        <div class="h-9 relative flex items-center justify-center my-0.5">
                            @if($school->label_stamp_url)
                                <img src="{{ asset($school->label_stamp_url) }}" alt="Stempel & TTD" class="max-h-12 w-auto object-contain">
                            @endif
                        </div>

                        <p class="font-bold underline underline-offset-1 text-black text-[7.5pt]">{{ $school->principal_name ?: $school->label_signer_name }}</p>
                        <p class="font-mono text-[6.5pt] text-slate-700">NIP. {{ $school->principal_nip ?: $school->label_signer_nip }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
    @endforeach
@endif
@endsection
