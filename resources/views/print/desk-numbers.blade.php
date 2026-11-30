@extends('layouts.print')

@section('title', 'Cetak Nomor Meja Saja')
@section('document-name', 'Nomor Meja Saja - ' . ($school->label_school_name ?? $school->name))
@section('page-size', '215mm 330mm')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '5mm 6mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm)')

@section('content')
<!-- TOOLBAR OPSI & FILTER CETAK (NON-PRINT) -->
<div class="no-print max-w-5xl mx-auto my-3 bg-slate-900 text-white p-3 rounded-xl border border-slate-800 shadow-xl flex flex-wrap items-center justify-between gap-3 text-xs">
    <!-- Tab Switcher antara Nomor Meja Saja & Label Meja Peserta -->
    <div class="flex items-center space-x-1.5 bg-slate-800 p-1 rounded-lg border border-slate-700">
        <span class="px-2.5 py-1 bg-blue-600 text-white font-bold rounded shadow-xs flex items-center space-x-1">
            <span>🏷️</span>
            <span>Nomor Meja Saja</span>
        </span>
        <a href="{{ route('print.desk-labels') }}" class="px-2.5 py-1 text-slate-300 hover:text-white hover:bg-slate-700/60 font-medium rounded transition flex items-center space-x-1">
            <span>👤</span>
            <span>Label Meja Peserta (Lengkap)</span>
        </a>
    </div>

    <!-- Form Kontrol Opsi -->
    <form method="GET" action="{{ route('print.desk-numbers') }}" class="flex flex-wrap items-center gap-2">
        <!-- Pilihan Ruangan -->
        <div class="flex items-center space-x-1">
            <label for="room_id" class="text-slate-400 font-medium">Ruang:</label>
            <select name="room_id" id="room_id" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
                <option value="all" {{ ($selectedRoomId ?? 'all') === 'all' ? 'selected' : '' }}>Semua Ruang (Ruang 01 s/d {{ $allRooms->count() }})</option>
                <option value="universal" {{ ($selectedRoomId ?? 'all') === 'universal' ? 'selected' : '' }}>Universal (Tanpa Kode Ruang)</option>
                <optgroup label="Pilih Ruang Spesifik:">
                    @foreach($allRooms as $r)
                        <option value="{{ $r->id }}" {{ ($selectedRoomId ?? '') == $r->id ? 'selected' : '' }}>{{ $r->code }} ({{ $r->name }})</option>
                    @endforeach
                </optgroup>
            </select>
        </div>

        <!-- Jumlah Meja per Ruang -->
        <div class="flex items-center space-x-1">
            <label for="max_desks" class="text-slate-400 font-medium">Jumlah Meja:</label>
            <select name="max_desks" id="max_desks" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
                <option value="" {{ empty($maxDesksInput) ? 'selected' : '' }}>Sesuai Ruang (20 Meja)</option>
                <option value="16" {{ $maxDesksInput == 16 ? 'selected' : '' }}>16 Meja (01-16)</option>
                <option value="20" {{ $maxDesksInput == 20 ? 'selected' : '' }}>20 Meja (01-20)</option>
                <option value="24" {{ $maxDesksInput == 24 ? 'selected' : '' }}>24 Meja (01-24)</option>
                <option value="30" {{ $maxDesksInput == 30 ? 'selected' : '' }}>30 Meja (01-30)</option>
            </select>
        </div>

        <!-- Layout Format Lembar -->
        <div class="flex items-center space-x-1">
            <label for="per_page" class="text-slate-400 font-medium">Format:</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
                <option value="6" {{ ($perPage ?? 6) == 6 ? 'selected' : '' }}>6 Meja / Lembar (Hemat)</option>
                <option value="4" {{ ($perPage ?? 6) == 4 ? 'selected' : '' }}>4 Meja / Lembar (Besar)</option>
                <option value="8" {{ ($perPage ?? 6) == 8 ? 'selected' : '' }}>8 Meja / Lembar (Kompak)</option>
            </select>
        </div>

        @if(request('room_id') || request('max_desks') || request('per_page'))
            <a href="{{ route('print.desk-numbers') }}" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded border border-slate-700 transition text-[11px]">
                Reset
            </a>
        @endif
    </form>
</div>

<!-- HALAMAN LEMBAR CETAK NOMOR MEJA -->
@forelse($targetRooms as $room)
    @php
        $deskCount = (int) ($room->capacity ?: 20);
        $deskNumbers = range(1, $deskCount);
        $chunks = array_chunk($deskNumbers, $perPage ?? 6);
        $roomNumberStr = preg_replace('/[^0-9]/', '', (string)$room->code);
    @endphp

    @foreach($chunks as $chunkIndex => $chunk)
    <div class="page-sheet !p-[4mm_5mm]" style="font-family: Arial, Helvetica, sans-serif;">
        <!-- Keterangan Header Lembar (Non-Print) -->
        <div class="no-print text-center mb-2 pb-1 border-b border-slate-300 text-slate-600 text-xs font-semibold flex justify-between items-center">
            <span>{{ !empty($room->code) ? "Ruang {$room->code} ({$room->name})" : 'Nomor Meja Universal' }}</span>
            <span class="text-[11px] text-slate-500">Lembar {{ $chunkIndex + 1 }} dari {{ count($chunks) }} (Meja {{ sprintf('%02d', reset($chunk)) }} - {{ sprintf('%02d', end($chunk)) }})</span>
        </div>

        @if(($perPage ?? 6) == 4)
            <!-- FORMAT 4 MEJA PER LEMBAR (GRID 2 x 2, UKURAN BESAR ~100 x 125 mm) -->
            <div class="grid grid-cols-2 gap-3.5">
                @foreach($chunk as $num)
                <div class="card-item border-2 border-black p-3 bg-white text-black flex flex-col justify-between overflow-hidden shadow-2xs relative" style="height: 124mm; max-height: 125mm; box-sizing: border-box; break-inside: avoid; page-break-inside: avoid;">
                    <!-- 1. Header Kartu Nomor Meja -->
                    <div>
                        <div class="flex items-center justify-between pb-1.5 border-b-2 border-black">
                            <div class="flex items-center space-x-2">
                                <div class="w-10 h-10 flex items-center justify-center shrink-0">
                                    @if($school->card_logo_url)
                                        <img src="{{ asset($school->card_logo_url) }}" alt="Logo" class="max-h-10 max-w-10 object-contain">
                                    @elseif($school->logo_left_url)
                                        <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-10 max-w-10 object-contain">
                                    @else
                                        <div class="w-9 h-9 border border-black flex items-center justify-center text-[6pt] font-bold">LOGO</div>
                                    @endif
                                </div>
                                <div class="leading-tight">
                                    <div class="font-black text-[9pt] uppercase tracking-wide text-black">
                                        {{ $school->label_school_name ?? $school->name }}
                                    </div>
                                    <div class="text-[7pt] font-extrabold uppercase text-slate-700 tracking-wider mt-0.5">
                                        {{ $school->label_header_line_2 ?? 'ASESMEN SUMATIF' }}
                                    </div>
                                </div>
                            </div>

                            @if(!empty($room->code))
                                <div class="bg-black text-white font-mono font-black text-[9pt] px-2.5 py-1 rounded text-center tracking-wider">
                                    RUANG {{ sprintf('%02d', (int)$roomNumberStr ?: 1) }}
                                </div>
                            @else
                                <div class="border border-black font-bold text-[7.5pt] px-2 py-0.5 rounded text-center text-slate-700 uppercase">
                                    RUANG UJIAN
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- 2. Angka Nomor Meja Raksasa & Jelas -->
                    <div class="flex-1 flex flex-col items-center justify-center py-2 text-center">
                        <div class="text-[12pt] font-extrabold uppercase tracking-[0.25em] text-slate-800 border-b-2 border-black pb-0.5 px-6">
                            NOMOR MEJA
                        </div>
                        <div class="font-mono font-black text-[68pt] leading-none text-black tracking-tight my-2">
                            {{ sprintf('%02d', $num) }}
                        </div>
                        <div class="text-[7.5pt] font-semibold text-slate-500 uppercase tracking-wider">
                            PUSAT SISTEM KENDALI ASESMEN
                        </div>
                    </div>

                    <!-- 3. Footer Kartu -->
                    <div class="border-t border-slate-400 pt-1 flex items-center justify-between text-[7pt] text-slate-700 font-medium">
                        <span>{{ $assessment->name ?? 'Asesmen Sumatif' }}</span>
                        <span class="font-mono">T.A. {{ $assessment->academic_year ?? '2026/2027' }}</span>
                    </div>
                </div>
                @endforeach
            </div>

        @elseif(($perPage ?? 6) == 8)
            <!-- FORMAT 8 MEJA PER LEMBAR (GRID 2 x 4, UKURAN RINGKAS ~100 x 62 mm) -->
            <div class="grid grid-cols-2 gap-2">
                @foreach($chunk as $num)
                <div class="card-item border-[1.5px] border-black p-1.5 bg-white text-black flex flex-col justify-between overflow-hidden shadow-2xs relative" style="height: 62mm; max-height: 63mm; box-sizing: border-box; break-inside: avoid; page-break-inside: avoid;">
                    <!-- Header -->
                    <div class="flex items-center justify-between pb-0.5 border-b border-black">
                        <div class="flex items-center space-x-1.5">
                            <div class="w-6 h-6 flex items-center justify-center shrink-0">
                                @if($school->card_logo_url)
                                    <img src="{{ asset($school->card_logo_url) }}" alt="Logo" class="max-h-6 max-w-6 object-contain">
                                @elseif($school->logo_left_url)
                                    <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-6 max-w-6 object-contain">
                                @endif
                            </div>
                            <div class="font-black text-[7.5pt] uppercase truncate max-w-[130px]">
                                {{ $school->label_school_name ?? $school->name }}
                            </div>
                        </div>
                        @if(!empty($room->code))
                            <span class="bg-black text-white font-mono font-black text-[7pt] px-1.5 py-0.5 rounded">
                                R.{{ sprintf('%02d', (int)$roomNumberStr ?: 1) }}
                            </span>
                        @endif
                    </div>

                    <!-- Nomor Meja Besar -->
                    <div class="flex-1 flex flex-col items-center justify-center py-0.5 text-center">
                        <div class="text-[7pt] font-extrabold uppercase tracking-widest text-slate-700">
                            NOMOR MEJA
                        </div>
                        <div class="font-mono font-black text-[38pt] leading-none text-black tracking-tight my-0.5">
                            {{ sprintf('%02d', $num) }}
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="border-t border-slate-300 pt-0.5 flex items-center justify-between text-[6pt] text-slate-500">
                        <span>{{ $assessment->name ?? 'Asesmen Sumatif' }}</span>
                        <span>T.A. {{ $assessment->academic_year ?? '2026/2027' }}</span>
                    </div>
                </div>
                @endforeach
            </div>

        @else
            <!-- FORMAT 6 MEJA PER LEMBAR (GRID 2 x 3, UKURAN IDEAL ~100 x 86 mm - REKOMENDASI HEMAT KERTAS) -->
            <div class="grid grid-cols-2 gap-2.5">
                @foreach($chunk as $num)
                <div class="card-item border-[1.8px] border-black p-2 bg-white text-black flex flex-col justify-between overflow-hidden shadow-2xs relative" style="height: 86mm; max-height: 86mm; box-sizing: border-box; break-inside: avoid; page-break-inside: avoid;">
                    <!-- 1. Header Kartu Nomor Meja -->
                    <div>
                        <div class="flex items-center justify-between pb-1 border-b-[1.5px] border-black">
                            <div class="flex items-center space-x-2 min-w-0">
                                <div class="w-8 h-8 flex items-center justify-center shrink-0">
                                    @if($school->card_logo_url)
                                        <img src="{{ asset($school->card_logo_url) }}" alt="Logo" class="max-h-8 max-w-8 object-contain">
                                    @elseif($school->logo_left_url)
                                        <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-8 max-w-8 object-contain">
                                    @else
                                        <div class="w-7 h-7 border border-black flex items-center justify-center text-[5pt] font-bold">LOGO</div>
                                    @endif
                                </div>
                                <div class="leading-tight min-w-0">
                                    <div class="font-black text-[8.5pt] uppercase tracking-wide text-black truncate">
                                        {{ $school->label_school_name ?? $school->name }}
                                    </div>
                                    <div class="text-[6.5pt] font-extrabold uppercase text-slate-700 tracking-wider mt-0.5">
                                        {{ $school->label_header_line_2 ?? 'ASESMEN SUMATIF' }}
                                    </div>
                                </div>
                            </div>

                            @if(!empty($room->code))
                                <div class="bg-black text-white font-mono font-black text-[8pt] px-2 py-0.5 rounded text-center tracking-wider shrink-0 ml-1">
                                    RUANG {{ sprintf('%02d', (int)$roomNumberStr ?: 1) }}
                                </div>
                            @else
                                <div class="border border-black font-bold text-[7pt] px-1.5 py-0.5 rounded text-center text-slate-700 uppercase shrink-0 ml-1">
                                    RUANG UJIAN
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- 2. Angka Nomor Meja Besar & Jelas -->
                    <div class="flex-1 flex flex-col items-center justify-center py-1 text-center">
                        <div class="text-[9pt] font-extrabold uppercase tracking-[0.2em] text-slate-800 border-b border-black pb-0.5 px-4">
                            NOMOR MEJA
                        </div>
                        <div class="font-mono font-black text-[52pt] leading-none text-black tracking-tight my-1">
                            {{ sprintf('%02d', $num) }}
                        </div>
                        <div class="text-[6.5pt] font-semibold text-slate-500 uppercase tracking-wider">
                            SMP NEGERI 9 PROBOLINGGO
                        </div>
                    </div>

                    <!-- 3. Footer Kartu -->
                    <div class="border-t border-slate-300 pt-0.5 flex items-center justify-between text-[6.5pt] text-slate-600 font-medium">
                        <span>{{ $assessment->name ?? 'Asesmen Sumatif' }}</span>
                        <span class="font-mono">T.A. {{ $assessment->academic_year ?? '2026/2027' }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
    @endforeach
@empty
    <div class="page-sheet flex flex-col items-center justify-center p-12 text-center text-slate-600">
        <p class="font-bold text-slate-800">Tidak ada ruangan yang ditemukan.</p>
    </div>
@endforelse
@endsection
