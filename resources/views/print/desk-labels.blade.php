@extends('layouts.print')

@section('title', 'Cetak Label Nomor Meja Peserta')
@section('page-size', '215mm 330mm')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '5mm 6mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm) - 15 Label / Lembar')
@section('document-name', 'Label Nomor Meja Peserta - ' . ($school->label_school_name ?? $school->name))

@section('content')
<!-- TOOLBAR OPSI TAB & FILTER CETAK (NON-PRINT) -->
<div class="no-print max-w-5xl mx-auto my-3 bg-slate-900 text-white p-3 rounded-xl border border-slate-800 shadow-xl flex flex-wrap items-center justify-between gap-3 text-xs">
    <div class="flex items-center space-x-1.5 bg-slate-800 p-1 rounded-lg border border-slate-700">
        <a href="{{ route('print.desk-numbers') }}" class="px-2.5 py-1 text-slate-300 hover:text-white hover:bg-slate-700/60 font-medium rounded transition flex items-center space-x-1">
            <span>🏷️</span>
            <span>Nomor Meja Saja (Angka Besar)</span>
        </a>
        <span class="px-2.5 py-1 bg-blue-600 text-white font-bold rounded shadow-xs flex items-center space-x-1">
            <span>👤</span>
            <span>Label Meja Peserta (15 / Lembar)</span>
        </span>
    </div>

    <!-- Filter Ruangan -->
    <form method="GET" action="{{ route('print.desk-labels') }}" class="flex items-center space-x-2">
        <label for="room_id" class="text-slate-400 font-medium">Filter Ruangan:</label>
        <select name="room_id" id="room_id" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2.5 py-1 font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
            <option value="all" {{ ($selectedRoomId ?? 'all') === 'all' ? 'selected' : '' }}>Semua Ruangan</option>
            @if(isset($allRooms))
                @foreach($allRooms as $r)
                    <option value="{{ $r->id }}" {{ ($selectedRoomId ?? '') == $r->id ? 'selected' : '' }}>
                        {{ $r->code }} ({{ $r->name }})
                    </option>
                @endforeach
            @endif
        </select>
    </form>

    <div class="text-slate-400 text-xs hidden md:block">
        Format hemat: 1 lembar F4 berisi <strong>15 label</strong> (3 kolom × 5 baris).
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
        // 15 label per lembar kertas (Grid 3 Kolom x 5 Baris)
        $chunks = $allocations->chunk(15);
    @endphp

    @foreach($chunks as $pageIndex => $pageAllocations)
    <div class="page-sheet {{ (!$loop->last || !$loop->parent->last) ? 'page-break' : '' }}">
        <!-- Header Info (Non-Print) -->
        <div class="text-center mb-2 no-print border-b border-slate-300 pb-1 flex justify-between items-center text-xs text-slate-600">
            <span class="font-bold uppercase">{{ $room->code }} ({{ $room->name }}) &bull; Halaman {{ $pageIndex + 1 }} dari {{ $chunks->count() }}</span>
            <span class="text-[11px] bg-slate-100 px-2 py-0.5 rounded font-mono">{{ $pageAllocations->count() }} label pada lembar ini</span>
        </div>

        <!-- Grid 3 Kolom x 5 Baris (Total 15 Label per Lembar) -->
        <div class="grid grid-cols-3 gap-2 p-0">
            @foreach($pageAllocations as $alloc)
            <!-- CARD LABEL MEJA PESERTA (UKURAN KOMPAK 15 PER LEMBAR) -->
            <div class="card-item border-[1.5px] border-black p-1.5 bg-white text-black flex flex-col justify-between" style="height: 53mm; max-height: 53.5mm; box-sizing: border-box; break-inside: avoid; page-break-inside: avoid;">
                
                <!-- 1. KOP KARTU LABEL -->
                <div>
                    <div class="flex items-center gap-1.5">
                        <!-- Logo Kiri -->
                        <div class="w-8 h-8 flex items-center justify-center shrink-0">
                            @if($school->label_logo_url)
                                <img src="{{ asset($school->label_logo_url) }}" alt="Logo" class="max-h-8 max-w-8 object-contain">
                            @elseif($school->card_logo_url)
                                <img src="{{ asset($school->card_logo_url) }}" alt="Logo" class="max-h-8 max-w-8 object-contain">
                            @elseif($school->logo_left_url)
                                <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-8 max-w-8 object-contain">
                            @else
                                <div class="w-7 h-7 border border-black flex items-center justify-center text-[5pt] font-black">
                                    LOGO
                                </div>
                            @endif
                        </div>

                        <!-- Teks Kop Tengah -->
                        <div class="flex-1 text-center leading-tight">
                            <div class="font-extrabold text-[6pt] uppercase tracking-wider text-black">
                                {{ $school->label_header_line_1 ?? 'NOMOR MEJA PESERTA' }}
                            </div>
                            <div class="font-bold text-[5pt] uppercase tracking-tight text-slate-700">
                                {{ $school->label_header_line_2 ?? 'SUMATIF AKHIR SEMESTER' }}
                            </div>
                            <div class="font-black text-[6.5pt] uppercase tracking-tight text-black truncate">
                                {{ $school->label_school_name ?? $school->name }}
                            </div>
                        </div>
                    </div>

                    <!-- Garis Pemisah Kop -->
                    <div class="border-b-[1.5px] border-black my-1"></div>

                    <!-- 2. DATA NOMOR PESERTA & RUANG/MEJA -->
                    <div class="flex items-center justify-between text-[6.5pt] font-bold text-black pb-0.5">
                        <div class="flex items-center space-x-1">
                            <span class="text-slate-500 font-semibold">No:</span>
                            <span class="font-mono font-black text-[7.5pt]">{{ $alloc->exam_number }}</span>
                        </div>
                        <div class="bg-black text-white px-1.5 py-0.5 rounded font-mono font-bold text-[6.5pt] leading-none">
                            R.{{ sprintf('%02d', (int)preg_replace('/[^0-9]/', '', $room->code) ?: 1) }} - M.{{ sprintf('%02d', $alloc->seat_number) }}
                        </div>
                    </div>

                    <!-- 3. NAMA PESERTA DI BAWAHNYA (NAMA PANJANG BISA 2 BARIS TANPA TERPOTONG) -->
                    <div class="mt-0.5">
                        <div class="text-[5pt] font-bold text-slate-500 uppercase leading-none mb-0.5">Nama Peserta:</div>
                        <div class="border-[1.2px] border-black bg-slate-50 px-1 py-0.5 text-center font-black uppercase text-[6.8pt] leading-tight min-h-[19px] max-h-[22px] flex items-center justify-center break-words text-black overflow-hidden" title="{{ $alloc->student->name }}">
                            {{ $alloc->student->name }}
                        </div>
                    </div>
                </div>

                <!-- 4. FOOTER: KELAS & PENGESAHAN KEPALA SEKOLAH -->
                <div class="flex items-end justify-between pt-0.5 border-t border-slate-300 text-[5.5pt] leading-tight mt-auto">
                    <div class="leading-tight pb-0.5">
                        <span class="text-slate-500 font-medium">Kelas:</span>
                        <strong class="font-bold text-black">{{ $alloc->student->class_name }}</strong>
                    </div>

                    <div class="text-center w-36 leading-none">
                        <p class="font-semibold text-slate-700 text-[5.5pt] truncate">{{ $school->label_signer_title ?? 'Kepala Sekolah' }}</p>
                        <div class="h-10 relative flex items-center justify-center my-0.5">
                            @if($school->label_stamp_url)
                                <img src="{{ asset($school->label_stamp_url) }}" alt="TTD & Stempel" class="max-h-10 max-w-[135px] object-contain">
                            @endif
                        </div>
                        <p class="font-bold underline text-black text-[6pt] truncate">{{ $school->principal_name ?: $school->label_signer_name }}</p>
                        <p class="font-mono text-[5pt] text-slate-600 truncate">NIP. {{ $school->principal_nip ?: $school->label_signer_nip }}</p>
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