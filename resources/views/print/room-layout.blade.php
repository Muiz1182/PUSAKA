@extends('layouts.print')

@section('title', 'Cetak Denah Ruang & Label Tempelan')
@section('page-size', '215mm 330mm portrait')
@section('page-orientation', 'portrait')
@section('page-paper', 'F4')
@section('page-margin', '5mm 6mm')
@section('page-info', 'Kertas: F4 / Folio Portrait (215 x 330 mm)')
@section('document-name', 'Denah & Label Ruang - ' . $school->name)

@section('content')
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
            <p>{{ $school->regency }}, 4 Desember 2026</p>
            <p class="font-bold">Ketua Panitia Asesmen Semester Ganjil</p>
            <div class="h-10"></div>
            <p class="font-black underline text-black">{{ $school->committee_leader_name }}</p>
            <p class="font-mono text-[7.5pt]">NIP. {{ $school->committee_leader_nip }}</p>
        </div>
    </div>
</div>

<!-- HALAMAN 2: LABEL TEMPEL MEJA PESERTA (SIAP GUNTING) -->
<div class="page-sheet page-break">
    <div class="text-center mb-3 border-b-2 border-black pb-1">
        <h2 class="text-xs font-bold uppercase tracking-wider">LABEL NOMOR MEJA PESERTA - {{ $room->code }}</h2>
        <p class="text-[8pt] text-slate-600">Gunting sesuai garis tepi dan tempelkan di sudut kanan atas meja peserta.</p>
    </div>

    <div class="grid grid-cols-2 gap-4">
        @foreach($allocations as $alloc)
        <!-- LABEL MEJA SESUAI GAMBAR CONTOH -->
        <div class="border-2 border-black p-3 bg-white text-black flex flex-col justify-between" style="min-height: 85mm; max-height: 90mm;">
            <!-- Kop Label -->
            <div>
                <div class="flex items-center pb-1">
                    <div class="w-12 h-12 flex items-center justify-center shrink-0 pr-1">
                        @if($school->label_logo_url)
                            <img src="{{ asset($school->label_logo_url) }}" alt="Logo" class="max-h-12 max-w-12 object-contain">
                        @else
                            <div class="w-10 h-10 border border-black flex items-center justify-center text-[6pt] font-bold">LOGO</div>
                        @endif
                    </div>
                    <div class="flex-1 text-center leading-tight">
                        <div class="font-black text-[8.5pt] uppercase tracking-wide text-black">{{ $school->label_header_line_1 ?? 'NOMOR MEJA' }}</div>
                        <div class="font-extrabold text-[7.5pt] uppercase text-black mt-0.5">{{ $school->label_header_line_2 ?? 'SUMATIF AKHIR SEMESTER GANJIL' }}</div>
                        <div class="font-black text-[9pt] uppercase tracking-wide text-black mt-0.5">{{ $school->label_school_name ?? $school->name }}</div>
                        <div class="text-[6.5pt] text-slate-800">{{ $school->label_school_address ?? $school->address }}</div>
                    </div>
                </div>

                <div class="border-b-2 border-black mb-2"></div>

                <!-- Data Peserta -->
                <div class="space-y-1.5 text-[8pt] font-bold text-black px-0.5">
                    <div class="flex items-center">
                        <span class="w-24 shrink-0">Nomor Peserta</span>
                        <span class="w-3 text-center shrink-0">:</span>
                        <span class="font-mono font-black">{{ $alloc->exam_number }}</span>
                    </div>

                    <div class="flex items-center">
                        <span class="w-24 shrink-0">Nama Peserta</span>
                        <span class="w-3 text-center shrink-0">:</span>
                        <div class="flex-1 border-2 border-black py-0.5 px-2 text-center font-black uppercase text-[8pt] truncate bg-white">
                            {{ $alloc->student->name }}
                        </div>
                    </div>

                    <div class="flex items-center">
                        <span class="w-24 shrink-0">Kelas / Ruang</span>
                        <span class="w-3 text-center shrink-0">:</span>
                        <span>{{ $alloc->student->class_name }}/ {{ preg_replace('/[^0-9]/', '', $room->code) ?: $room->code }}</span>
                    </div>
                </div>
            </div>

            <!-- Tanda Tangan -->
            <div class="flex justify-end pt-1">
                <div class="text-center text-[6.5pt] relative w-40 leading-tight">
                    <p class="font-medium text-slate-800">{{ $school->label_city_date ?? ($school->regency . ', ' . now()->translatedFormat('d F Y')) }}</p>
                    <p class="font-bold text-black">{{ $school->label_signer_title ?? ('Kepala ' . ($school->label_school_name ?? $school->name)) }}</p>
                    <div class="h-8 relative flex items-center justify-center my-0.5">
                        @if($school->label_stamp_url)
                            <img src="{{ asset($school->label_stamp_url) }}" alt="Stempel" class="max-h-10 w-auto object-contain">
                        @endif
                    </div>
                    <p class="font-bold underline text-black">{{ $school->principal_name ?: $school->label_signer_name }}</p>
                    <p class="font-mono text-[6pt]">NIP. {{ $school->principal_nip ?: $school->label_signer_nip }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- HALAMAN 3: LABEL PINTU RUANG UJIAN (BANNER PINTU) -->
<div class="page-sheet {{ !$loop->last ? 'page-break' : '' }} flex flex-col justify-between text-center" style="min-height: 297mm;">
    <div>
        <x-print-header :school="$school" :assessment="$assessment" />

        <div class="my-10">
            <h3 class="text-lg font-bold uppercase tracking-widest text-slate-600">LOKASI UJIAN / ASESMEN</h3>
            <div class="border-4 border-black p-8 my-6 bg-slate-50">
                <h1 class="text-5xl font-black uppercase tracking-tight text-black">{{ $room->code }}</h1>
                <p class="text-xl font-bold uppercase text-slate-700 mt-2">{{ $room->name }}</p>
            </div>
        </div>

        <div class="border-2 border-black p-6 bg-white my-8 max-w-xl mx-auto">
            <h4 class="text-sm font-bold uppercase tracking-wider text-slate-700 mb-3">DAFTAR PESERTA UJIAN:</h4>
            <div class="flex justify-center items-center space-x-4 text-xl font-mono font-black text-black">
                <span>{{ $allocations->first()?->exam_number ?? '00-00-000' }}</span>
                <span class="text-slate-400">s.d.</span>
                <span>{{ $allocations->last()?->exam_number ?? '00-00-000' }}</span>
            </div>
            <p class="text-xs text-slate-600 mt-3">
                Kapasitas: {{ $room->capacity }} Peserta | Terdaftar: {{ $allocations->count() }} Siswa
            </p>
        </div>

        <div class="border border-black p-4 max-w-lg mx-auto text-left text-xs space-y-1 bg-slate-50">
            <p class="font-bold text-center border-b border-black pb-1 mb-2">TATA TERTIB PESERTA:</p>
            <p>1. Memasuki ruangan dengan tertib paling lambat 15 menit sebelum ujian dimulai.</p>
            <p>2. Membawa Kartu Peserta Ujian dan alat tulis pribadi.</p>
            <p>3. Dilarang membawa HP / gawai dan catatan dalam bentuk apa pun.</p>
            <p>4. Menempati meja sesuai dengan nomor peserta yang tertera.</p>
        </div>
    </div>

    <div class="pb-8">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest">PUSAKA - PUSAT SISTEM KENDALI ASESMEN</p>
    </div>
</div>
@endforeach
@endsection
