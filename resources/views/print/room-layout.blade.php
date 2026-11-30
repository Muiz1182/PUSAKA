@extends('layouts.print')

@section('title', 'Cetak Denah Tempat Duduk Ruang')
@section('page-size', '215mm 330mm')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '5mm 6mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm)')
@section('document-name', 'Denah Tempat Duduk Ruang - ' . $school->name)

@section('content')
<!-- TOOLBAR FILTER RUANGAN (NON-PRINT) -->
<div class="no-print max-w-4xl mx-auto my-3 bg-slate-900 text-white p-3 rounded-xl border border-slate-800 shadow-xl flex flex-wrap items-center justify-between gap-3 text-xs">
    <div class="flex items-center space-x-2">
        <span class="text-blue-400 font-bold flex items-center space-x-1">
            <span>🗺️</span>
            <span>Denah Tempat Duduk Ruang</span>
        </span>
        <span class="text-slate-400">Total <strong>{{ $rooms->count() }}</strong> Ruangan (Murni 1 Halaman / Ruang)</span>
    </div>

    <form method="GET" action="{{ route('print.room-layout') }}" class="flex items-center space-x-2">
        <label for="room_id" class="text-slate-400 font-medium">Pilih Ruang:</label>
        <select name="room_id" id="room_id" onchange="this.form.submit()" class="bg-slate-800 text-white border border-slate-700 rounded px-2 py-1 font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
            <option value="">Semua Ruangan</option>
            @foreach(\App\Models\Room::where('school_id', $school->id)->orderBy('code')->get() as $r)
                <option value="{{ $r->id }}" {{ request('room_id') == $r->id ? 'selected' : '' }}>{{ $r->code }} ({{ $r->name }})</option>
            @endforeach
        </select>
        @if(request('room_id'))
            <a href="{{ route('print.room-layout') }}" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded border border-slate-700 text-[11px]">Reset</a>
        @endif
    </form>
</div>

@foreach($rooms as $room)
@php
    $allocations = $room->seatAllocations()->where('assessment_id', $assessment->id)->orderBy('seat_number')->get();
    $totalDesks = max(10, (int) ceil(($room->capacity ?: 20) / 2));
@endphp

<!-- HALAMAN 1: DENAH TATA LETAK MEJA RUANG UJIAN (PERSIS CONTOH FOTO) -->
@php
    $roomNum = (int) preg_replace('/[^0-9]/', '', $room->code) ?: 1;

    // Helper warna kelas: Kelas 7 = Pink, Kelas 8 = Kuning, Kelas 9 = Hijau
    $getClassColor = function($className) {
        $cn = strtoupper(trim((string)$className));
        if (str_starts_with($cn, 'IX') || preg_match('/\bIX\b/i', $cn) || str_starts_with($cn, '9')) {
            return ['bg' => 'bg-[#86EFAC]', 'hex' => '#86EFAC', 'name' => 'Kelas IX', 'label' => 'Kelas IX (Hijau)'];
        } elseif (str_starts_with($cn, 'VIII') || preg_match('/\bVIII\b/i', $cn) || str_starts_with($cn, '8')) {
            return ['bg' => 'bg-[#FEF08A]', 'hex' => '#FEF08A', 'name' => 'Kelas VIII', 'label' => 'Kelas VIII (Kuning)'];
        } elseif (str_starts_with($cn, 'VII') || preg_match('/\bVII\b/i', $cn) || str_starts_with($cn, '7')) {
            return ['bg' => 'bg-[#F472B6]', 'hex' => '#F472B6', 'name' => 'Kelas VII', 'label' => 'Kelas VII (Pink)'];
        }
        return ['bg' => 'bg-[#86EFAC]', 'hex' => '#86EFAC', 'name' => $className, 'label' => $className];
    };

    // Dapatkan nomor meja maksimum
    $maxSeatNumber = $allocations->max('seat_number') ?: 0;
    $totalDesks = max(16, (int) ceil($maxSeatNumber / 2));
    $numRows = (int) ceil($totalDesks / 4);
@endphp

<div class="page-sheet page-break" style="font-family: Arial, Helvetica, sans-serif;">
    <!-- 1. KOP RESMI DENAH PESERTA (PERSIS GAMBAR CONTOH) -->
    <div class="border-2 border-black flex items-stretch bg-white">
        <!-- Logo Kiri -->
        <div class="w-20 border-r-2 border-black flex items-center justify-center p-1.5 shrink-0">
            @if($school->logo_left_url)
                <img src="{{ asset($school->logo_left_url) }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
            @else
                <img src="{{ asset('images/pusaka-logo.png') }}" alt="Logo" class="max-h-16 max-w-16 object-contain">
            @endif
        </div>

        <!-- Teks Kop Tengah -->
        <div class="flex-1 text-center py-1.5 px-3 leading-tight flex flex-col justify-center">
            <h1 class="font-black text-[10.5pt] uppercase tracking-wide text-black">
                DENAH TEMPAT DUDUK PESERTA
            </h1>
            <h2 class="font-extrabold text-[9.5pt] uppercase tracking-wide text-black mt-0.5">
                ASESMEN SUMATIF AKHIR SEMESTER GANJIL
            </h2>
            <h3 class="font-black text-[12pt] uppercase tracking-wider text-black mt-0.5">
                {{ $school->name }}
            </h3>
            <p class="font-bold text-[9pt] text-black mt-0.5">
                Tahun Pelajaran {{ $assessment->academic_year ?? '2026-2027' }}
            </p>
        </div>

        <!-- Nomor Ruang Kanan Sesuai Gambar -->
        <div class="border-l-2 border-black flex items-stretch shrink-0">
            <div class="w-7 border-r border-black flex items-center justify-center bg-white">
                <span class="text-[7pt] font-black uppercase tracking-widest -rotate-90 whitespace-nowrap text-black">
                    NOMOR RUANG :
                </span>
            </div>
            <div class="w-20 flex items-center justify-center bg-white p-1">
                <span class="font-black text-[38pt] leading-none text-black tracking-tighter">
                    {{ sprintf('%02d', $roomNum) }}
                </span>
            </div>
        </div>
    </div>

    <!-- 2. AREA PENGAWAS DI SEBELAH KIRI ATAS -->
    <div class="my-2.5">
        <div class="inline-block border-2 border-black bg-white px-5 py-1 text-center font-black text-[9pt] uppercase tracking-wider text-black shadow-xs">
            PENGAWAS I
        </div>
    </div>

    <!-- 3. MATRIKS MEJA SNAKE 4 KOLOM (PERSIS FOTO CONTOH) -->
    <div class="space-y-2.5 my-2">
        @for($r = 0; $r < $numRows; $r++)
        <div class="grid grid-cols-4 gap-2.5">
            @for($c = 0; $c < 4; $c++)
                @php
                    // Formula Snake / U-pattern:
                    // Baris genap (0, 2, 4): Kiri ke Kanan
                    // Baris ganjil (1, 3): Kanan ke Kiri
                    if ($r % 2 == 0) {
                        $desk = ($r * 4) + $c + 1;
                    } else {
                        $desk = ($r * 4) + (3 - $c) + 1;
                    }

                    $seatLeft = ($desk * 2) - 1;
                    $seatRight = $desk * 2;
                    $allocLeft = $allocations->firstWhere('seat_number', $seatLeft);
                    $allocRight = $allocations->firstWhere('seat_number', $seatRight);
                @endphp

                @if($desk <= $totalDesks)
                @php
                    $colorLeft = $allocLeft ? $getClassColor($allocLeft->student->class_name) : ['bg' => 'bg-slate-100', 'hex' => '#F1F5F9'];
                    $colorRight = $allocRight ? $getClassColor($allocRight->student->class_name) : ['bg' => 'bg-slate-100', 'hex' => '#F1F5F9'];
                @endphp
                <!-- Meja Fisik 2 Kursi -->
                <div class="border-2 border-black bg-white p-0.5 shadow-xs">
                    <div class="grid grid-cols-2 gap-1 text-center">
                        <!-- Kursi Kiri (Sesuai Warna Jenjang Kelas Siswa) -->
                        <div class="flex flex-col">
                            <div class="border border-black py-0.5 px-0.5 font-black text-[8pt] leading-tight {{ $allocLeft ? $colorLeft['bg'] . ' text-black' : 'bg-slate-100 text-slate-400' }}" style="background-color: {{ $allocLeft ? $colorLeft['hex'] : '#F1F5F9' }};">
                                {{ $allocLeft ? $allocLeft->exam_number : '-' }}
                            </div>
                            <div class="border border-t-0 border-black bg-white h-9 px-1 flex items-center justify-center">
                                <span class="font-bold text-[6pt] leading-tight uppercase text-black line-clamp-2">
                                    {{ $allocLeft ? $allocLeft->student->name : '' }}
                                </span>
                            </div>
                        </div>

                        <!-- Kursi Kanan (Sesuai Warna Jenjang Kelas Siswa) -->
                        <div class="flex flex-col">
                            <div class="border border-black py-0.5 px-0.5 font-black text-[8pt] leading-tight {{ $allocRight ? $colorRight['bg'] . ' text-black' : 'bg-slate-100 text-slate-400' }}" style="background-color: {{ $allocRight ? $colorRight['hex'] : '#F1F5F9' }};">
                                {{ $allocRight ? $allocRight->exam_number : '-' }}
                            </div>
                            <div class="border border-t-0 border-black bg-white h-9 px-1 flex items-center justify-center">
                                <span class="font-bold text-[6pt] leading-tight uppercase text-black line-clamp-2">
                                    {{ $allocRight ? $allocRight->student->name : '' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- Slot Kosong -->
                <div class="h-14"></div>
                @endif
            @endfor
        </div>
        @endfor
    </div>

    <!-- 4. FOOTER: KETERANGAN KELAS (WARNA) & TANDA TANGAN (PERSIS FOTO) -->
    <div class="flex justify-between items-end pt-3 text-[8pt] avoid-break">
        <!-- Keterangan Warna Kelas (Kiri Bawah): Pink = Kelas 7, Kuning = Kelas 8, Hijau = Kelas 9 -->
        <div class="space-y-1">
            <p class="font-bold text-black">Keterangan :</p>
            <div class="flex items-center space-x-2">
                <div class="w-8 h-3.5 border border-black bg-[#F472B6]" style="background-color: #F472B6;"></div>
                <span class="font-bold text-black">: Kelas VII</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-8 h-3.5 border border-black bg-[#FEF08A]" style="background-color: #FEF08A;"></div>
                <span class="font-bold text-black">: Kelas VIII</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-8 h-3.5 border border-black bg-[#86EFAC]" style="background-color: #86EFAC;"></div>
                <span class="font-bold text-black">: Kelas IX</span>
            </div>
        </div>

        <!-- Tanda Tangan Ketua Panitia (Kanan Bawah) -->
        <div class="text-left w-60 text-[8pt] text-black leading-tight">
            <p>{{ $school->regency }}, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="font-bold">Ketua Panitia Asesmen</p>
            <div class="h-10"></div>
            <p class="font-black underline text-black">{{ $school->committee_leader_name }}</p>
            <p class="font-mono text-[7.5pt]">NIP. {{ $school->committee_leader_nip }}</p>
        </div>
    </div>
</div>
@endforeach
@endsection
