@extends('layouts.print')

@section('title', 'Cetak Kartu Peserta Ujian')
@section('document-name', 'Kartu Peserta Ujian - ' . ($school->card_school_name ?? $school->name))
@section('page-size', '215mm 330mm')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '4mm 5mm')
@section('page-info', 'Format: 9 Kartu / Lembar F4 (3x3)')

@section('content')
@if($allocations->isEmpty())
    <div class="page-sheet flex flex-col items-center justify-center p-12 text-center text-slate-600" style="min-height: 200mm;">
        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4 text-3xl">
            📭
        </div>
        <h2 class="text-lg font-bold text-slate-800">Belum Ada Data Kartu Peserta</h2>
        <p class="text-xs text-slate-500 mt-1 max-w-md">
            Database murid saat ini masih kosong. Silakan input atau paste nama murid di menu Peserta Siswa terlebih dahulu agar kartu ujian ter-generate otomatis.
        </p>
        <div class="mt-4 no-print">
            <a href="{{ route('students') }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded text-xs font-semibold shadow">
                <span>+ Input Data Murid Sekarang</span>
            </a>
        </div>
    </div>
@else
    @php
        // 9 kartu per lembar (Grid 3 kolom x 3 baris presisi tanpa overflow)
        $chunks = $allocations->chunk(9);
    @endphp

    @foreach($chunks as $pageIndex => $pageAllocations)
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
    @endforeach
@endif
@endsection
