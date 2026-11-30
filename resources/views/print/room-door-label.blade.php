@extends('layouts.print')

@section('title', 'Cetak Label Pintu Ruang Ujian')
@section('page-size', '215mm 330mm')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '6mm 8mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm)')
@section('document-name', 'Label Pintu Ruang - ' . $school->name)

@section('content')
<!-- TOOLBAR FILTER RUANGAN (NON-PRINT) -->
<div class="no-print max-w-4xl mx-auto my-3 bg-slate-900 text-white p-3 rounded-xl border border-slate-800 shadow-xl flex flex-wrap items-center justify-between gap-3 text-xs">
    <div class="flex items-center space-x-2">
        <span class="text-blue-400 font-bold flex items-center space-x-1">
            <span>🚪</span>
            <span>Label Pintu Ruang Ujian</span>
        </span>
        <span class="text-slate-400">Total <strong>{{ $rooms->count() }}</strong> Ruangan</span>
    </div>

    <form method="GET" action="{{ route('print.room-door-labels') }}" class="flex items-center space-x-2">
        <label for="room_id" class="text-slate-400 font-medium">Pilih Ruang:</label>
        <select name="room_id" id="room_id" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
            <option value="">Semua Ruangan</option>
            @foreach(\App\Models\Room::where('school_id', $school->id)->orderBy('code')->get() as $r)
                <option value="{{ $r->id }}" {{ request('room_id') == $r->id ? 'selected' : '' }}>{{ $r->code }} ({{ $r->name }})</option>
            @endforeach
        </select>
        @if(request('room_id'))
            <a href="{{ route('print.room-door-labels') }}" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded border border-slate-700 text-[11px]">Reset</a>
        @endif
    </form>
</div>

@foreach($rooms as $room)
@php
    $allocations = $room->seatAllocations()->where('assessment_id', $assessment->id)->orderBy('seat_number')->get();
@endphp
<div class="page-sheet flex flex-col justify-between text-center" style="min-height: 310mm; font-family: Arial, Helvetica, sans-serif;">
    <div>
        <!-- Kop Banner -->
        <div class="flex items-center pb-2 border-b-[2.5px] border-black">
            <div class="w-16 h-16 shrink-0 flex items-center justify-center mr-3">
                @if($school->logo_left_url)
                    <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                @else
                    <img src="{{ asset('images/pusaka-logo.png') }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
                @endif
            </div>
            <div class="flex-1 text-center leading-snug">
                <h3 class="font-extrabold text-[9.5pt] uppercase tracking-wider text-black">
                    {{ $school->header_line_1 ?? 'PEMERINTAH KOTA PROBOLINGGO' }}
                </h3>
                <h4 class="font-extrabold text-[9.5pt] uppercase tracking-wider text-black">
                    {{ $school->header_line_2 ?? 'DINAS PENDIDIKAN DAN KEBUDAYAAN' }}
                </h4>
                <h2 class="font-black text-[13pt] uppercase tracking-wide text-black mt-0.5">
                    {{ $school->name }}
                </h2>
                <p class="text-[8pt] text-neutral-800 mt-0.5">
                    {{ $school->address }} Telepon {{ $school->phone }} {{ $school->regency }}
                </p>
            </div>
        </div>

        <div class="my-8">
            <h3 class="text-base font-extrabold uppercase tracking-[0.2em] text-slate-700">LOKASI UJIAN / ASESMEN</h3>
            <div class="border-4 border-black p-8 my-5 bg-white shadow-xs">
                <h1 class="text-6xl font-black uppercase tracking-tight text-black">{{ $room->code }}</h1>
                <p class="text-2xl font-bold uppercase text-slate-800 mt-2">{{ $room->name }}</p>
            </div>
        </div>

        <div class="border-2 border-black p-6 bg-white my-6 max-w-xl mx-auto">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">DAFTAR PESERTA UJIAN:</h4>
            <div class="flex justify-center items-center space-x-4 text-2xl font-mono font-black text-black">
                <span>{{ $allocations->first()?->exam_number ?? '00-00-000' }}</span>
                <span class="text-slate-400 font-normal text-lg">s.d.</span>
                <span>{{ $allocations->last()?->exam_number ?? '00-00-000' }}</span>
            </div>
            <p class="text-xs text-slate-600 mt-2 font-medium">
                Kapasitas: {{ $room->capacity }} Peserta &bull; Terdaftar: {{ $allocations->count() }} Siswa
            </p>
        </div>

        <div class="border-2 border-black p-4 max-w-xl mx-auto text-left text-xs space-y-1.5 bg-slate-50">
            <p class="font-black text-center border-b border-black pb-1 mb-2 uppercase tracking-wider text-black">TATA TERTIB PESERTA UJIAN</p>
            <p>1. Memasuki ruangan dengan tertib paling lambat 15 menit sebelum ujian dimulai.</p>
            <p>2. Membawa Kartu Peserta Ujian dan alat tulis pribadi.</p>
            <p>3. Dilarang membawa HP / gawai dan catatan dalam bentuk apa pun ke dalam ruang ujian.</p>
            <p>4. Menempati meja sesuai dengan nomor peserta yang telah dialokasikan.</p>
        </div>
    </div>

    <div class="pb-6">
        <p class="text-[8pt] font-bold text-slate-500 uppercase tracking-widest">PUSAKA - PUSAT SISTEM KENDALI ASESMEN</p>
    </div>
</div>
@endforeach
@endsection
