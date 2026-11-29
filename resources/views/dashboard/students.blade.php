@extends('layouts.app')

@section('title', 'Database Murid (Langkah 1)')

@section('content')
<div class="space-y-6" x-data="{ 
    showPasteModal: false, 
    showAddModal: false, 
    showUploadModal: false,
    editStudentData: null,
    sampleData: `ABDULLAH AL GHAZALI\t7001\tVII A\tRuang 1\nAISYAH PUTRI KIRANA\t7002\tVII A\tRuang 1\nBIMA ARYA PRATAMA\t7003\tVII B\tRuang 2\nCINTA AULIA PERMATA\t7004\tVII B\tRuang 2\nDIMAS PRASETYA\t7005\tVII C\tRuang 3\nELSA RAHMAWATI\t7006\tVII C\tRuang 3`
}">

    <!-- Banner Utama: Langkah 1 Pengoperasian PUSAKA (Brand PUSAKA Royal Palette) -->
    <div class="bg-gradient-to-r from-[#0B0F19] via-[#0F172A] to-[#1E293B] rounded-2xl p-6 text-white border border-slate-800 shadow-md relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-60 h-60 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center space-x-2 text-[10px] font-bold text-sky-300 uppercase tracking-wider bg-blue-950/70 px-2.5 py-0.5 rounded-full border border-sky-400/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                    <span>LANGKAH 1 DARI SISTEM PUSAKA</span>
                </div>
                <h1 class="text-2xl font-black tracking-tight text-white flex items-center gap-2">
                    <span>Database Master Murid & Peserta Ujian</span>
                </h1>
                <p class="text-xs text-slate-300 max-w-2xl leading-relaxed">
                    Template data murid hanya memerlukan 4 kolom praktis: <strong>Nama</strong>, <strong>No Peserta</strong>, <strong>Kelas</strong>, dan <strong>Ruang</strong>. Begitu data tersimpan, ruangan, denah, kartu peserta, label meja, daftar hadir, dan berita acara langsung otomatis aktif!
                </p>
            </div>

            <!-- Tombol Aksi Cepat Input -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="showPasteModal = true" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm transition flex items-center space-x-2 cursor-pointer ring-1 ring-blue-400/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Paste dari Excel</span>
                </button>

                <button type="button" @click="showUploadModal = true" class="bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-semibold text-xs px-3.5 py-2.5 rounded-lg border border-slate-700 transition flex items-center space-x-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span>Upload CSV</span>
                </button>

                <button type="button" @click="showAddModal = true" class="bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-semibold text-xs px-3.5 py-2.5 rounded-lg border border-slate-700 transition flex items-center space-x-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah 1 Siswa</span>
                </button>

                @if($totalStudents > 0)
                    <form action="{{ route('students.reset') }}" method="POST" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin mengosongkan seluruh database murid? Seluruh alokasi kursi dan nomor peserta akan direset.')" class="inline">
                        @csrf
                        <button type="submit" class="bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs px-3 py-2.5 rounded-lg transition cursor-pointer" title="Kosongkan Database Murid">
                            <span>Reset Kosong</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if($totalStudents === 0)
        <!-- KONDISI AWAL KOSONGAN (Clean Slate Onboarding Estetik) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 text-center shadow-xs">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-blue-100 shadow-xs">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>

            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Database Murid Masih Bersih & Kosong</h2>
            <p class="text-sm text-slate-600 mt-1.5 max-w-xl mx-auto leading-relaxed">
                Sistem PUSAKA siap mengolah data Anda. Template pengisian murid kini sangat ringkas, hanya memerlukan: <strong>Nama</strong>, <strong>No Peserta</strong>, <strong>Kelas</strong>, dan <strong>Ruang</strong>:
            </p>

            <!-- 3 Pilihan Input Intuitif -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8 max-w-4xl mx-auto text-left">
                <!-- Card 1: Paste dari Excel -->
                <div class="border-2 border-blue-500/40 hover:border-blue-500 bg-blue-50/20 rounded-xl p-5 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-blue-900 bg-blue-100 px-2.5 py-0.5 rounded-full border border-blue-200">
                                Rekomendasi Tercepat
                            </span>
                            <span class="text-xl">📋</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Copy-Paste dari Excel</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Buka file Excel Anda, blok 4 kolom data siswa (<strong>Nama, No Peserta, Kelas, Ruang</strong>), tekan Ctrl+C, lalu paste di sini.
                        </p>
                    </div>
                    <button type="button" @click="showPasteModal = true" class="mt-4 w-full bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs py-2.5 px-4 rounded-lg transition cursor-pointer text-center ring-1 ring-blue-400/30">
                        Buka Area Paste Excel →
                    </button>
                </div>

                <!-- Card 2: Upload CSV -->
                <div class="border border-slate-200 hover:border-blue-300 bg-slate-50/60 rounded-xl p-5 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-700 bg-slate-200 px-2.5 py-0.5 rounded-full">
                                File Spreadsheet
                            </span>
                            <span class="text-xl">📁</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Upload File CSV</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Upload berkas spreadsheet berformat .csv atau unduh contoh template resmi PUSAKA.
                        </p>
                    </div>
                    <div class="mt-4 space-y-2">
                        <button type="button" @click="showUploadModal = true" class="w-full bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs py-2 px-3 rounded-lg transition cursor-pointer text-center">
                            Upload File CSV
                        </button>
                        <a href="{{ route('students.template') }}" class="block text-center text-xs text-blue-600 hover:text-blue-800 font-semibold underline">
                            Unduh Contoh Template CSV
                        </a>
                    </div>
                </div>

                <!-- Card 3: Form Tambah Manual -->
                <div class="border border-slate-200 hover:border-blue-300 bg-slate-50/60 rounded-xl p-5 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-700 bg-slate-200 px-2.5 py-0.5 rounded-full">
                                Satuan
                            </span>
                            <span class="text-xl">✍️</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Tambah Siswa Satuan</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Ketik manual data satu per satu untuk menambahkan murid baru secara fleksibel.
                        </p>
                    </div>
                    <button type="button" @click="showAddModal = true" class="mt-4 w-full bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs py-2.5 px-4 rounded-lg transition cursor-pointer text-center">
                        Buka Form Tambah Siswa
                    </button>
                </div>
            </div>
        </div>
    @else
        <!-- Filter & Metrik Bar -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <form method="GET" action="{{ route('students') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <select name="class_name" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded-lg px-3 py-1.5 bg-white text-slate-700 font-medium focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kelas ({{ $totalStudents }})</option>
                    @foreach($classes as $c)
                        <option value="{{ $c }}" {{ request('class_name') == $c ? 'selected' : '' }}>Kelas {{ $c }}</option>
                    @endforeach
                </select>

                <div class="relative flex-1 sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NISN, atau NIS..." class="text-xs border border-slate-300 rounded-lg pl-3 pr-8 py-1.5 w-full bg-white text-slate-700 focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-xs px-3.5 py-1.5 rounded-lg font-semibold transition cursor-pointer">
                    Cari
                </button>
                @if(request('class_name') || request('search'))
                    <a href="{{ route('students') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">Reset</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-500 pr-2">
                    Total: <strong class="text-slate-900 font-mono">{{ $totalStudents }} Murid</strong> &bull; Terpetakan: <strong class="text-blue-700 font-mono">{{ $allocatedStudents }}</strong>
                </span>
                <a href="{{ route('print.student-cards') }}" target="_blank" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs px-3 py-1.5 rounded-lg shadow-xs transition flex items-center space-x-1">
                    <span>🖨️ Cetak Kartu</span>
                </a>
                <a href="{{ route('print.desk-labels') }}" target="_blank" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs px-3 py-1.5 rounded-lg shadow-xs transition flex items-center space-x-1">
                    <span>🏷️ Cetak Label</span>
                </a>
            </div>
        </div>

        <!-- Tabel Daftar Murid -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 w-12 text-center">No</th>
                            <th class="px-5 py-3">No. Peserta</th>
                            <th class="px-5 py-3">Nama Lengkap Murid</th>
                            <th class="px-5 py-3 text-center">Kelas</th>
                            <th class="px-5 py-3">Ruang Ujian</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($students as $s)
                        @php
                            $alloc = $s->seatAllocations()->where('assessment_id', $assessment->id)->first();
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3 text-center text-slate-400 font-semibold font-mono">
                                {{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}
                            </td>
                            <td class="px-5 py-3 font-mono font-bold text-slate-900">
                                <span class="bg-blue-50 text-blue-900 px-2 py-0.5 rounded border border-blue-200 font-bold">
                                    {{ $alloc?->exam_number ?? $s->nis }}
                                </span>
                            </td>
                            <td class="px-5 py-3 font-bold text-slate-900 uppercase">
                                {{ $s->name }}
                            </td>
                            <td class="px-5 py-3 text-center">
                                <span class="inline-block bg-slate-900 text-white font-bold px-2.5 py-0.5 rounded text-[11px]">
                                    {{ $s->class_name }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                @if($alloc)
                                    <span class="text-slate-900 font-bold">Ruang {{ (int) preg_replace('/[^0-9]/', '', $alloc->room->code) ?: $alloc->room->code }}</span>
                                    <span class="text-slate-500 font-mono text-[11px]">(Meja {{ sprintf('%02d', $alloc->seat_number) }})</span>
                                @elseif($s->room_target)
                                    <span class="text-slate-900 font-semibold">{{ $s->room_target }}</span>
                                @else
                                    <span class="text-amber-600 font-medium">Auto Alokasi</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center space-x-1">
                                    <button type="button" @click="editStudentData = {{ json_encode($s) }}" class="text-slate-600 hover:text-blue-700 font-semibold px-2 py-1 rounded hover:bg-slate-100 transition cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('students.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus siswa {{ $s->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold px-2 py-1 rounded hover:bg-rose-50 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-500">
                                Tidak ada siswa yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($students->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- MODAL 1: PASTE DARI EXCEL (SANGAT MUDAH & CEPAT) -->
    <div x-show="showPasteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base flex items-center gap-2">
                        <span>📋 Paste Langsung dari Excel / Google Sheets</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Template hanya memerlukan: Nama, No Peserta, Kelas, dan Ruang.</p>
                </div>
                <button type="button" @click="showPasteModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>

            <form action="{{ route('students.import-paste') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wide">
                            Area Paste Data Murid (4 Kolom Tab-Separated)
                        </label>
                        <button type="button" @click="$refs.pasteTextarea.value = sampleData" class="text-xs text-blue-600 hover:text-blue-800 font-semibold underline cursor-pointer">
                            + Isi Contoh 6 Siswa
                        </button>
                    </div>
                    <textarea x-ref="pasteTextarea" name="raw_data" rows="8" placeholder="Contoh:&#10;ABDULLAH AL GHAZALI	7001	VII A	Ruang 1&#10;AISYAH PUTRI KIRANA	7002	VII A	Ruang 1&#10;BIMA ARYA PRATAMA	7003	VII B	Ruang 2" required class="w-full font-mono text-xs border border-slate-300 rounded-lg p-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-hidden"></textarea>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Format 4 kolom: <strong>[Nama] [No Peserta] [Kelas] [Ruang]</strong>. Ruangan dapat dikosongkan jika ingin dialokasikan otomatis oleh sistem.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas Default (Jika kolom kelas kosong)</label>
                        <input type="text" name="default_class" value="VII A" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                    <div class="flex items-end justify-end space-x-2">
                        <button type="button" @click="showPasteModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-5 py-2 rounded-lg shadow-sm transition cursor-pointer">
                            Simpan & Terapkan →
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: UPLOAD CSV -->
    <div x-show="showUploadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-bold text-base">📁 Upload File CSV / Spreadsheet</h3>
                <button type="button" @click="showUploadModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form action="{{ route('students.import-file') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Pilih File CSV (Format: Nama, No Peserta, Kelas, Ruang)</label>
                    <input type="file" name="file" accept=".csv,.txt" required class="block w-full text-xs text-slate-700 border border-slate-300 rounded-lg p-2 bg-slate-50">
                    <p class="text-[11px] text-slate-500 mt-1">Gunakan pemisah koma (,), titik koma (;), atau tab.</p>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                    <a href="{{ route('students.template') }}" class="text-xs text-blue-600 hover:text-blue-800 font-semibold underline">
                        Unduh Template (Nama, No Peserta, Kelas, Ruang)
                    </a>
                    <div class="flex items-center space-x-2">
                        <button type="button" @click="showUploadModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2 rounded-lg shadow-sm">
                            Upload & Proses
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: TAMBAH SATU SISWA -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-bold text-base">✍️ Tambah Siswa Baru</h3>
                <button type="button" @click="showAddModal = false" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form action="{{ route('students.store') }}" method="POST" class="p-6 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Murid *</label>
                    <input type="text" name="name" required placeholder="Contoh: ABDULLAH AL GHAZALI" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. Peserta *</label>
                        <input type="text" name="nis" required placeholder="Contoh: 7001" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas *</label>
                        <input type="text" name="class_name" required placeholder="Contoh: VII A" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Ujian (Opsional)</label>
                    <input type="text" name="room_target" placeholder="Contoh: Ruang 1 (kosongkan jika auto)" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                </div>
                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2 rounded-lg shadow-sm">
                        Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: EDIT SISWA -->
    <div x-show="editStudentData !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200">
            <div class="bg-[#0B0F19] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="font-bold text-base">✏️ Edit Data Murid</h3>
                <button type="button" @click="editStudentData = null" class="text-slate-400 hover:text-white text-lg font-bold">✕</button>
            </div>
            <form :action="'/peserta-siswa/' + (editStudentData ? editStudentData.id : '')" method="POST" class="p-6 space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Murid *</label>
                    <input type="text" name="name" :value="editStudentData ? editStudentData.name : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. Peserta *</label>
                        <input type="text" name="nis" :value="editStudentData ? editStudentData.nis : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas *</label>
                        <input type="text" name="class_name" :value="editStudentData ? editStudentData.class_name : ''" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Ujian (Opsional)</label>
                    <input type="text" name="room_target" :value="editStudentData ? (editStudentData.room_target || '') : ''" placeholder="Contoh: Ruang 1" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
                </div>
                <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editStudentData = null" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">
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
