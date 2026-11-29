@extends('layouts.print')

@section('title', 'Cetak Kartu Panitia & Pengawas Ujian')
@section('page-size', '215mm 330mm portrait')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '5mm 6mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm)')
@section('document-name', 'Kartu Panitia & Pengawas - ' . $school->name)

@section('content')
@if($proctors->isEmpty())
    <div class="page-sheet flex flex-col items-center justify-center p-12 text-center text-slate-600" style="min-height: 200mm;">
        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4 text-3xl">
            🪪
        </div>
        <h2 class="text-lg font-bold text-slate-800">Belum Ada Data Pengawas / Panitia</h2>
        <p class="text-xs text-slate-500 mt-1 max-w-md">
            Silakan masukkan data guru pengawas atau panitia pada menu Jadwal & Pengawas terlebih dahulu.
        </p>
        <div class="mt-4 no-print">
            <a href="{{ route('proctors') }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded text-xs font-semibold shadow">
                <span>+ Input Data Pengawas</span>
            </a>
        </div>
    </div>
@else
    @php
        $chunks = $proctors->chunk(4); // 4 ID cards per page
    @endphp

    @foreach($chunks as $pageIndex => $pageProctors)
    <div class="page-sheet {{ !$loop->last ? 'page-break' : '' }}">
        <div class="grid grid-cols-2 gap-8">
            @foreach($pageProctors as $proctor)
            <div class="border-2 border-black rounded-lg overflow-hidden flex flex-col justify-between bg-white text-black shadow-none relative" style="height: 125mm;">
                <!-- Header Kartu -->
                <div class="bg-slate-900 text-white p-3 text-center border-b-2 border-black">
                    <div class="flex items-center justify-center space-x-2 mb-1">
                        @if($school->idcard_logo_url)
                            <img src="{{ asset($school->idcard_logo_url) }}" alt="Logo" class="max-h-8 max-w-8 object-contain">
                        @endif
                        <p class="text-[8pt] font-semibold tracking-widest uppercase text-sky-400">
                            {{ $school->idcard_header_line_1 ?? 'PANITIA ASESMEN SUMATIF' }}
                        </p>
                    </div>
                    <h3 class="text-[10pt] font-bold uppercase tracking-tight">{{ $school->idcard_school_name ?? $school->name }}</h3>
                    <p class="text-[7pt] text-slate-300">{{ $school->idcard_sub_title ?? ('TAHUN AJARAN ' . $assessment->academic_year) }}</p>
                </div>

                <!-- Body Kartu -->
                <div class="p-4 flex flex-col items-center text-center flex-1 justify-center space-y-3">
                    <!-- Foto Frame -->
                    <div class="w-20 h-24 border-2 border-black flex flex-col items-center justify-center bg-slate-100 text-slate-500 rounded">
                        <span class="text-[8pt] font-bold">FOTO</span>
                        <span class="text-[7pt]">3 x 4</span>
                    </div>

                    <!-- Nama & NIP -->
                    <div>
                        <h2 class="text-sm font-bold uppercase text-slate-900 tracking-wide">{{ $proctor->name }}</h2>
                        <p class="font-mono text-xs text-slate-700 mt-0.5">NIP: {{ $proctor->nip ?? '-' }}</p>
                    </div>

                    <!-- Role Badge -->
                    <div class="inline-block px-4 py-1 bg-slate-900 text-white font-bold text-xs uppercase tracking-wider rounded border border-black">
                        {{ strtoupper($proctor->role === 'pengawas' ? 'PENGAWAS UJIAN' : ($proctor->role === 'proktor' ? 'PROKTOR / TEKNISI' : 'PANITIA PELAKSANA')) }}
                    </div>
                </div>

                <!-- Footer Tanda Tangan -->
                <div class="p-3 border-t-2 border-black bg-slate-50 flex items-center justify-between text-[7.5pt]">
                    <div>
                        <p class="text-slate-500">Masa Berlaku:</p>
                        <p class="font-bold text-slate-800">{{ $assessment->semester }} {{ $assessment->academic_year }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-slate-600">{{ $school->regency }}, {{ now()->translatedFormat('d F Y') }}</p>
                        <p class="font-bold uppercase text-slate-900">Ketua Panitia Asesmen</p>
                        <p class="font-bold underline mt-6 text-slate-900">{{ $school->committee_leader_name }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
@endif
@endsection
