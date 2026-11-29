@extends('layouts.app')

@section('title', 'Ruang & Denah Meja Ujian')

@section('content')
<div class="space-y-6" x-data="{ 
    activeRoom: '{{ $rooms->first()?->id }}',
    showAddRoomModal: false,
    showBatchModal: false,
    editRoomData: null
}">
    <!-- Header Utama & Aksi Ruangan -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <div class="inline-flex items-center space-x-1.5 text-[10px] font-bold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-full border border-sky-200 mb-1.5">
                <span>LANGKAH 2</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Ruang & Denah Meja</h1>
            <p class="text-xs text-slate-600 mt-1 max-w-2xl leading-relaxed">
                Ruangan ujian <strong>bebas ditambah sebanyak apa pun</strong> sesuai kebutuhan sekolah (bisa 5, 8, 10, 15, 20 ruang atau lebih). Atur kapasitas meja, susunan kolom meja, serta strategi pembagian kursi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Tombol Tambah Ruang Baru -->
            <button type="button" @click="showAddRoomModal = true" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-3.5 py-2.5 rounded-lg shadow-sm transition flex items-center space-x-1.5 cursor-pointer ring-1 ring-blue-400/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>+ Tambah Ruang</span>
            </button>

            <!-- Tombol Generator Cepat (Buat Banyak Ruang Sekaligus) -->
            <button type="button" @click="showBatchModal = true" class="bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-semibold text-xs px-3.5 py-2.5 rounded-lg border border-slate-700 transition flex items-center space-x-1.5 cursor-pointer">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <span>Generator Ruang Cepat</span>
            </button>

            <!-- Form Re-allocate -->
            <form action="{{ route('engine.allocate-seats') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="strategy" value="interleaved_class">
                <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 transition flex items-center space-x-1.5 cursor-pointer" title="Tata Ulang Kursi">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Hitung Kursi</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Ringkasan Statistik Ruangan -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Jumlah Ruangan</span>
            <div class="text-2xl font-black text-slate-900 mt-1 font-mono">{{ $rooms->count() }} Ruang</div>
            <span class="text-[11px] text-blue-600 font-medium">Siap Digunakan</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Total Daya Tampung</span>
            <div class="text-2xl font-black text-slate-900 mt-1 font-mono">{{ $rooms->sum('capacity') }} Meja</div>
            <span class="text-[11px] text-slate-500">Kapasitas Maksimal</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Murid Teralokasi</span>
            <div class="text-2xl font-black text-blue-700 mt-1 font-mono">{{ $rooms->sum(fn($r) => $r->seatAllocations->count()) }} Siswa</div>
            <span class="text-[11px] text-slate-500">Mendapatkan Kursi</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Kursi Kosong</span>
            <div class="text-2xl font-black text-slate-600 mt-1 font-mono">{{ max(0, $rooms->sum('capacity') - $rooms->sum(fn($r) => $r->seatAllocations->count())) }} Meja</div>
            <span class="text-[11px] text-slate-500">Sisa Meja Tersedia</span>
        </div>
    </div>

    @php
        $totalAllocations = $rooms->sum(fn($r) => $r->seatAllocations->count());
    @endphp

    @if($rooms->isEmpty())
        <!-- State Kosong Ruangan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-xs">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-3 text-3xl">
                🚪
            </div>
            <h2 class="text-lg font-bold text-slate-900">Belum Ada Ruangan Ujian</h2>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto leading-relaxed">
                Silakan buat ruangan secara manual atau gunakan Generator Ruang Cepat untuk membuat beberapa ruangan sekaligus.
            </p>
            <div class="mt-5 flex items-center justify-center gap-2">
                <button type="button" @click="showAddRoomModal = true" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm">
                    + Tambah Ruang Baru
                </button>
                <button type="button" @click="showBatchModal = true" class="bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm">
                    ⚡ Buat 5 / 10 Ruang Otomatis
                </button>
            </div>
        </div>
    @else
        @if($totalAllocations === 0)
            <div class="bg-amber-50/80 border border-amber-200 rounded-2xl p-5 text-amber-950 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xs">
                <div class="flex items-center space-x-3">
                    <span class="text-2xl">💡</span>
                    <div>
                        <h3 class="font-bold text-sm text-amber-950">Denah Meja Ruangan Menunggu Input Murid</h3>
                        <p class="text-xs text-amber-900 mt-0.5">
                            Ruangan ujian telah siap. Masukkan data murid di menu <strong>1. Data Murid</strong> agar nomor peserta dan denah meja terisi otomatis.
                        </p>
                    </div>
                </div>
                <a href="{{ route('students') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs px-4 py-2 rounded-lg transition shrink-0">
                    + Input Data Murid Sekarang
                </a>
            </div>
        @endif

        <!-- Room Selection Tabs (Bisa Banyak Ruangan, Tab Scrollable) -->
        <div class="flex items-center space-x-2 border-b border-slate-200 overflow-x-auto pb-1">
            @foreach($rooms as $r)
            <button 
                @click="activeRoom = '{{ $r->id }}'"
                :class="activeRoom === '{{ $r->id }}' ? 'border-b-2 border-blue-600 text-blue-700 font-bold bg-white shadow-xs' : 'text-slate-600 hover:text-slate-900 font-medium hover:bg-slate-100'"
                class="px-4 py-2.5 text-xs rounded-t-xl transition flex items-center space-x-2 shrink-0 cursor-pointer">
                <span class="font-mono font-bold">{{ $r->code }}</span>
                <span>({{ $r->name }})</span>
                <span class="bg-slate-100 text-slate-700 px-1.5 py-0.5 rounded text-[10px] font-semibold border border-slate-200">
                    {{ $r->seatAllocations->count() }}/{{ $r->capacity }}
                </span>
            </button>
            @endforeach
        </div>

        <!-- Active Room Interactive Floor Plan -->
        @foreach($rooms as $r)
        <div x-show="activeRoom === '{{ $r->id }}'" class="space-y-4">
            <!-- Room Info Bar & Action Links -->
            <div class="bg-[#0B0F19] text-white p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm border border-slate-800">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="font-mono font-black text-sky-400 text-base">{{ $r->code }}</span>
                        <span class="text-slate-400">&bull;</span>
                        <span class="font-bold text-sm">{{ $r->name }}</span>
                    </div>
                    <p class="text-xs text-slate-300 mt-0.5">
                        Kapasitas: <strong>{{ $r->capacity }} Siswa ({{ (int) ceil(($r->capacity ?: 20) / 2) }} Meja Fisik)</strong> | Terisi: <strong>{{ $r->seatAllocations->count() }} Siswa</strong> | Format: <strong>1 Meja = 2 Siswa</strong>
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="editRoomData = {{ json_encode($r) }}" class="bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white text-xs px-3 py-1.5 rounded-lg font-semibold border border-slate-700 transition cursor-pointer">
                        ✏️ Edit Ruang
                    </button>
                    <form action="{{ route('rooms.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $r->code }}?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs px-2.5 py-1.5 rounded-lg transition cursor-pointer" title="Hapus Ruangan">
                            🗑️ Hapus
                        </button>
                    </form>
                    <a href="{{ route('print.official-report', ['room_id' => $r->id]) }}" target="_blank" class="bg-slate-800 hover:bg-slate-700 text-xs px-3 py-1.5 rounded-lg font-medium border border-slate-700 transition">
                        🖨️ Berita Acara & Absen
                    </a>
                    <a href="{{ route('print.room-layout', ['room_id' => $r->id]) }}" target="_blank" class="bg-blue-600 hover:bg-blue-500 text-white text-xs px-3 py-1.5 rounded-lg font-semibold transition">
                        🖨️ Cetak Denah & Banner
                    </a>
                </div>
            </div>

            <!-- Interactive Classroom Visualization -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <!-- Front of Classroom -->
                <div class="mb-6 space-y-2">
                    <div class="bg-slate-100 text-center py-2.5 rounded-xl text-xs font-bold tracking-widest text-slate-700 uppercase border border-slate-200">
                        PAPAN TULIS &bull; DEPAN KELAS
                    </div>
                    <div class="flex justify-between items-center px-4">
                        <span class="text-xs bg-slate-100 border border-slate-300 px-4 py-1.5 rounded-lg font-bold text-slate-700">
                            🚪 PINTU MASUK
                        </span>
                        <span class="text-xs bg-blue-50 border border-blue-200 text-blue-900 px-6 py-1.5 rounded-lg font-bold">
                            🪑 MEJA PENGAWAS
                        </span>
                    </div>
                </div>

                <!-- Student Desks Matrix (Snake 4-Kolom Sesuai Denah Fisik Resmi) -->
                @php
                    $maxSeatNumber = $r->seatAllocations->max('seat_number') ?: 0;
                    $totalDesks = max(16, (int) ceil($maxSeatNumber / 2));
                    $numRows = (int) ceil($totalDesks / 4);

                    // Helper warna jenjang kelas: Kelas 7 = Pink, Kelas 8 = Kuning, Kelas 9 = Hijau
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
                @endphp

                <div class="space-y-3">
                    @for($row = 0; $row < $numRows; $row++)
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @for($col = 0; $col < 4; $col++)
                            @php
                                if ($row % 2 == 0) {
                                    $desk = ($row * 4) + $col + 1;
                                } else {
                                    $desk = ($row * 4) + (3 - $col) + 1;
                                }

                                $seatLeft = ($desk * 2) - 1;
                                $seatRight = $desk * 2;
                                $allocLeft = $r->seatAllocations->firstWhere('seat_number', $seatLeft);
                                $allocRight = $r->seatAllocations->firstWhere('seat_number', $seatRight);

                                $colorLeft = $allocLeft ? $getClassColor($allocLeft->student->class_name) : ['bg' => 'bg-slate-100', 'hex' => '#F1F5F9'];
                                $colorRight = $allocRight ? $getClassColor($allocRight->student->class_name) : ['bg' => 'bg-slate-100', 'hex' => '#F1F5F9'];
                            @endphp

                            @if($desk <= $totalDesks)
                            <div class="border-2 border-slate-900 rounded-xl bg-white p-1 shadow-xs hover:ring-2 hover:ring-blue-500 transition">
                                <div class="bg-slate-100 border-b border-slate-900 px-2 py-0.5 flex justify-between items-center text-[10px] font-bold font-mono">
                                    <span>MEJA {{ sprintf('%02d', $desk) }}</span>
                                    <span class="text-[9px] text-slate-500">2 Peserta</span>
                                </div>
                                <div class="grid grid-cols-2 gap-1 text-center pt-1">
                                    <!-- Kursi Kiri (Sesuai Jenjang) -->
                                    <div class="flex flex-col">
                                        <div class="border border-slate-900 py-0.5 px-0.5 font-bold font-mono text-xs text-slate-950 font-black {{ $allocLeft ? $colorLeft['bg'] : 'bg-slate-100 text-slate-400' }}" style="background-color: {{ $allocLeft ? $colorLeft['hex'] : '#F1F5F9' }};">
                                            {{ $allocLeft ? $allocLeft->exam_number : '-' }}
                                        </div>
                                        <div class="border border-t-0 border-slate-900 bg-white h-11 px-1 flex flex-col items-center justify-center text-[10px] leading-tight">
                                            @if($allocLeft)
                                                <span class="font-bold uppercase text-slate-900 line-clamp-2" title="{{ $allocLeft->student->name }}">
                                                    {{ $allocLeft->student->name }}
                                                </span>
                                                <span class="text-[9px] text-slate-500 font-semibold">{{ $allocLeft->student->class_name }}</span>
                                            @else
                                                <span class="text-slate-400 italic">Kosong</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Kursi Kanan (Sesuai Jenjang) -->
                                    <div class="flex flex-col">
                                        <div class="border border-slate-900 py-0.5 px-0.5 font-bold font-mono text-xs text-slate-950 font-black {{ $allocRight ? $colorRight['bg'] : 'bg-slate-100 text-slate-400' }}" style="background-color: {{ $allocRight ? $colorRight['hex'] : '#F1F5F9' }};">
                                            {{ $allocRight ? $allocRight->exam_number : '-' }}
                                        </div>
                                        <div class="border border-t-0 border-slate-900 bg-white h-11 px-1 flex flex-col items-center justify-center text-[10px] leading-tight">
                                            @if($allocRight)
                                                <span class="font-bold uppercase text-slate-900 line-clamp-2" title="{{ $allocRight->student->name }}">
                                                    {{ $allocRight->student->name }}
                                                </span>
                                                <span class="text-[9px] text-slate-500 font-semibold">{{ $allocRight->student->class_name }}</span>
                                            @else
                                                <span class="text-slate-400 italic">Kosong</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="h-20"></div>
                            @endif
                        @endfor
                    </div>
                    @endfor
                </div>

                <!-- Legend Keterangan Warna Lengkap di Dashboard: Pink (VII), Kuning (VIII), Hijau (IX) -->
                <div class="flex items-center space-x-4 pt-4 mt-4 border-t border-slate-200 text-xs">
                    <span class="font-bold text-slate-800">Keterangan Warna:</span>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-4 h-4 rounded bg-[#F472B6] border border-slate-900 inline-block"></span>
                        <span class="font-medium text-slate-700">Kelas VII</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-4 h-4 rounded bg-[#FEF08A] border border-slate-900 inline-block"></span>
                        <span class="font-medium text-slate-700">Kelas VIII</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-4 h-4 rounded bg-[#86EFAC] border border-slate-900 inline-block"></span>
                        <span class="font-medium text-slate-700">Kelas IX (Hijau)</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @endif

    <!-- MODAL 1: TAMBAH RUANG SATUAN -->
    <div x-show="showAddRoomModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-bold text-base">🚪 Tambah Ruangan Ujian</h3>
                <button type="button" @click="showAddRoomModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form action="{{ route('rooms.store') }}" method="POST" class="p-6 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Ruang *</label>
                    <input type="text" name="code" placeholder="Contoh: R-06" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono">
                    <p class="text-[10px] text-slate-500 mt-0.5">Gunakan format R-01, R-02, dst.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Ruang / Keterangan *</label>
                    <input type="text" name="name" placeholder="Contoh: Ruang 06 (Gedung B Lantai 2)" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kapasitas Meja *</label>
                        <input type="number" name="capacity" value="20" min="1" max="100" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Kolom *</label>
                        <input type="number" name="columns_count" value="4" min="2" max="10" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>
                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showAddRoomModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2 rounded-lg shadow-sm">
                        Simpan Ruangan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: GENERATOR RUANG CEPAT (BUAT BANYAK RUANG SEKALIGUS) -->
    <div x-show="showBatchModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base flex items-center gap-1.5">
                        <span class="text-amber-400">⚡</span>
                        <span>Generator Ruang Otomatis</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Buat 5, 10, 15, 20 ruangan sekaligus dalam 1 detik.</p>
                </div>
                <button type="button" @click="showBatchModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form action="{{ route('rooms.generate-batch') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Berapa Ruangan yang Ingin Dibuat? *</label>
                    <input type="number" name="count" value="8" min="1" max="50" required class="w-full text-sm font-bold border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    <p class="text-[11px] text-slate-500 mt-1">Misal: masukkan 8, 10, 15, 20 ruang sesuai kebutuhan asesmen.</p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kapasitas Meja per Ruang</label>
                        <input type="number" name="capacity" value="20" min="1" max="100" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kolom Meja</label>
                        <input type="number" name="columns_count" value="4" min="2" max="10" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan Pembuatan</label>
                    <select name="mode" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                        <option value="replace">Ganti / Reset Semua Ruangan dengan Daftar Baru Ini</option>
                        <option value="append">Tambahkan ke Ruangan yang Sudah Ada</option>
                    </select>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showBatchModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-5 py-2 rounded-lg shadow-sm cursor-pointer">
                        Generate Ruangan Sekarang →
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: EDIT RUANG -->
    <div x-show="editRoomData !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-bold text-base">✏️ Edit Ruangan Ujian</h3>
                <button type="button" @click="editRoomData = null" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form :action="'/ruang-denah/' + (editRoomData ? editRoomData.id : '')" method="POST" class="p-6 space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Ruang *</label>
                    <input type="text" name="code" :value="editRoomData ? editRoomData.code : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Ruang *</label>
                    <input type="text" name="name" :value="editRoomData ? editRoomData.name : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kapasitas Meja *</label>
                        <input type="number" name="capacity" :value="editRoomData ? editRoomData.capacity : 20" min="1" max="100" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Kolom *</label>
                        <input type="number" name="columns_count" :value="editRoomData ? editRoomData.columns_count : 4" min="2" max="10" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>
                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editRoomData = null" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2 rounded-lg shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
