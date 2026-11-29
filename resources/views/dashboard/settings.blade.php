@extends('layouts.app')

@section('title', 'Pusat Pengaturan Administrasi & Cetak Dokumen')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{
    // Tab Aktif: 'desk' | 'card' | 'official' | 'proctor'
    activeTab: 'desk',

    // DATA MODUL 1: KOP DOKUMEN RESMI (Daftar Hadir, Berita Acara, Denah)
    name: '{{ old('name', $school->name) }}',
    header1: '{{ old('header_line_1', $school->header_line_1 ?? 'PEMERINTAH PROVINSI JAWA BARAT') }}',
    header2: '{{ old('header_line_2', $school->header_line_2 ?? 'DINAS PENDIDIKAN KOTA BANDUNG') }}',
    address: '{{ old('address', $school->address) }}',
    subdistrict: '{{ old('subdistrict', $school->subdistrict) }}',
    regency: '{{ old('regency', $school->regency) }}',
    province: '{{ old('province', $school->province) }}',
    postalCode: '{{ old('postal_code', $school->postal_code) }}',
    npsn: '{{ old('npsn', $school->npsn) }}',
    phone: '{{ old('phone', $school->phone) }}',
    email: '{{ old('email', $school->email) }}',
    website: '{{ old('website', $school->website) }}',
    principalName: '{{ old('principal_name', $school->principal_name) }}',
    principalNip: '{{ old('principal_nip', $school->principal_nip) }}',
    committeeName: '{{ old('committee_leader_name', $school->committee_leader_name) }}',
    committeeNip: '{{ old('committee_leader_nip', $school->committee_leader_nip) }}',
    showLeft: {{ $school->show_logo_left ? 'true' : 'false' }},
    showRight: {{ $school->show_logo_right ? 'true' : 'false' }},
    logoLeftPreview: '{{ $school->logo_left_url ? asset($school->logo_left_url) : '' }}',
    logoRightPreview: '{{ $school->logo_right_url ? asset($school->logo_right_url) : '' }}',

    // DATA MODUL 2: KARTU PESERTA UJIAN (Contoh Gambar 1)
    cardHeader1: '{{ old('card_header_line_1', $school->card_header_line_1 ?? 'KARTU PESERTA ASESMEN SUMATIF') }}',
    cardHeader2: '{{ old('card_header_line_2', $school->card_header_line_2 ?? 'AKHIR SEMESTER GANJIL') }}',
    cardSchoolName: '{{ old('card_school_name', $school->card_school_name ?? 'SMP NEGERI 9') }}',
    cardSchoolAddress: '{{ old('card_school_address', $school->card_school_address ?? 'Jl. Cokroaminoto 11 Kanigaran') }}',
    cardLogoPreview: '{{ $school->card_logo_url ? asset($school->card_logo_url) : ($school->logo_left_url ? asset($school->logo_left_url) : '') }}',

    // DATA MODUL 3: LABEL NOMOR MEJA (Contoh Gambar 2)
    labelHeader1: '{{ old('label_header_line_1', $school->label_header_line_1 ?? 'NOMOR MEJA') }}',
    labelHeader2: '{{ old('label_header_line_2', $school->label_header_line_2 ?? 'SUMATIF AKHIR SEMESTER GANJIL') }}',
    labelSchoolName: '{{ old('label_school_name', $school->label_school_name ?? 'SMP NEGERI 9') }}',
    labelSchoolAddress: '{{ old('label_school_address', $school->label_school_address ?? 'Jl. Cokroaminoto 11 Kanigaran') }}',
    labelCityDate: '{{ old('label_city_date', $school->label_city_date ?? 'Probolinggo, 4 Desember 2025') }}',
    labelSignerTitle: '{{ old('label_signer_title', $school->label_signer_title ?? ('Kepala ' . ($school->label_school_name ?? $school->name))) }}',
    labelLogoPreview: '{{ $school->label_logo_url ? asset($school->label_logo_url) : ($school->card_logo_url ? asset($school->card_logo_url) : '') }}',
    labelStampPreview: '{{ $school->label_stamp_url ? asset($school->label_stamp_url) : '' }}',

    // DATA MODUL 4: KARTU PANITIA & PENGAWAS (ID Card B2)
    idcardHeader1: '{{ old('idcard_header_line_1', $school->idcard_header_line_1 ?? 'PANITIA ASESMEN SUMATIF') }}',
    idcardSchoolName: '{{ old('idcard_school_name', $school->idcard_school_name ?? 'SMP NEGERI 9') }}',
    idcardSubTitle: '{{ old('idcard_sub_title', $school->idcard_sub_title ?? 'TAHUN AJARAN 2026/2027') }}',
    idcardLogoPreview: '{{ $school->idcard_logo_url ? asset($school->idcard_logo_url) : ($school->card_logo_url ? asset($school->card_logo_url) : '') }}',

    // Handlers Upload Pratinjau
    handleLogoLeft(e) { const f = e.target.files[0]; if (f) this.logoLeftPreview = URL.createObjectURL(f); },
    handleLogoRight(e) { const f = e.target.files[0]; if (f) this.logoRightPreview = URL.createObjectURL(f); },
    handleCardLogo(e) { const f = e.target.files[0]; if (f) this.cardLogoPreview = URL.createObjectURL(f); },
    handleLabelLogo(e) { const f = e.target.files[0]; if (f) this.labelLogoPreview = URL.createObjectURL(f); },
    handleLabelStamp(e) { const f = e.target.files[0]; if (f) this.labelStampPreview = URL.createObjectURL(f); },
    handleIdcardLogo(e) { const f = e.target.files[0]; if (f) this.idcardLogoPreview = URL.createObjectURL(f); }
}">
    <!-- Header Halaman -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Pusat Pengaturan Kop & Dokumen Ujian</h1>
            <p class="text-xs text-slate-600 mt-1">
                Tersedia 4 modul pengaturan terpisah. Setiap modul dilengkapi formulir khusus dan pratinjau langsung yang terupdate secara real-time.
            </p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="text-xs text-slate-500 font-medium hidden sm:inline">Pintasan Cetak:</span>
            <a href="{{ route('print.desk-labels') }}" target="_blank" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-3 py-1.5 rounded shadow transition">
                Label Meja
            </a>
            <a href="{{ route('print.student-cards') }}" target="_blank" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3 py-1.5 rounded shadow transition">
                Kartu Peserta
            </a>
        </div>
    </div>

    <!-- 4 PILAHAN TAB MASTER PENGATURAN -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
        <!-- Tab 1: Label Nomor Meja -->
        <button 
            @click="activeTab = 'desk'"
            :class="activeTab === 'desk' ? 'border-blue-600 bg-blue-50/70 text-blue-950 font-bold ring-2 ring-blue-500/20' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 font-medium'"
            class="p-4 rounded-xl border text-left transition flex items-center space-x-3 cursor-pointer shadow-xs">
            <div :class="activeTab === 'desk' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'" class="w-10 h-10 rounded-lg flex items-center justify-center text-lg shrink-0">
                ?è∑Ô∏?            </div>
            <div class="leading-tight">
                <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Pengaturan 1</div>
                <div class="text-sm font-bold mt-0.5">Label Nomor Meja</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Format Stiker Meja Ujian</div>
            </div>
        </button>

        <!-- Tab 2: Kartu Peserta Ujian -->
        <button 
            @click="activeTab = 'card'"
            :class="activeTab === 'card' ? 'border-blue-600 bg-blue-50/70 text-blue-950 font-bold ring-2 ring-blue-500/20' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 font-medium'"
            class="p-4 rounded-xl border text-left transition flex items-center space-x-3 cursor-pointer shadow-xs">
            <div :class="activeTab === 'card' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'" class="w-10 h-10 rounded-lg flex items-center justify-center text-lg shrink-0">
                ?™™
            </div>
            <div class="leading-tight">
                <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Pengaturan 2</div>
                <div class="text-sm font-bold mt-0.5">Kartu Peserta Ujian</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Kop 4 Baris & Pas Foto</div>
            </div>
        </button>

        <!-- Tab 3: Kop Dokumen Resmi -->
        <button 
            @click="activeTab = 'official'"
            :class="activeTab === 'official' ? 'border-blue-600 bg-blue-50/70 text-blue-950 font-bold ring-2 ring-blue-500/20' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 font-medium'"
            class="p-4 rounded-xl border text-left transition flex items-center space-x-3 cursor-pointer shadow-xs">
            <div :class="activeTab === 'official' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'" class="w-10 h-10 rounded-lg flex items-center justify-center text-lg shrink-0">
                ?ìÑ
            </div>
            <div class="leading-tight">
                <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Pengaturan 3</div>
                <div class="text-sm font-bold mt-0.5">Kop Dokumen Resmi</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Daftar Hadir & Berita Acara</div>
            </div>
        </button>

        <!-- Tab 4: ID Card Panitia / Pengawas -->
        <button 
            @click="activeTab = 'proctor'"
            :class="activeTab === 'proctor' ? 'border-blue-600 bg-blue-50/70 text-blue-950 font-bold ring-2 ring-blue-500/20' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 font-medium'"
            class="p-4 rounded-xl border text-left transition flex items-center space-x-3 cursor-pointer shadow-xs">
            <div :class="activeTab === 'proctor' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'" class="w-10 h-10 rounded-lg flex items-center justify-center text-lg shrink-0">
                ?ëî
            </div>
            <div class="leading-tight">
                <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Pengaturan 4</div>
                <div class="text-sm font-bold mt-0.5">Kartu Pengawas / ID Card</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Format Lanyard B2 Panitia</div>
            </div>
        </button>
    </div>

    <!-- FORM UTAMA DENGAN SUBMISSION TERPADU -->
    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- ========================================================================= -->
        <!-- MODUL 1: PENGATURAN LABEL NOMOR MEJA PESERTA -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'desk'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Kolom Kiri: Form Input Label Meja -->
                <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                    <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Form Pengaturan Label Nomor Meja</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Data ini yang tercetak persis pada stiker meja ujian.</p>
                        </div>
                        <span class="text-[10px] font-bold bg-blue-100 text-blue-800 px-2.5 py-1 rounded">Format Gambar 2</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 1 Label (Judul Header)</label>
                            <input type="text" name="label_header_line_1" x-model="labelHeader1" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-bold focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 2 Label (Nama Asesmen/Ujian)</label>
                            <input type="text" name="label_header_line_2" x-model="labelHeader2" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-bold focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 3 Label (Nama Sekolah)</label>
                            <input type="text" name="label_school_name" x-model="labelSchoolName" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-black focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 4 Label (Alamat Sekolah)</label>
                            <input type="text" name="label_school_address" x-model="labelSchoolAddress" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Titimangsa (Kota & Tanggal)</label>
                            <input type="text" name="label_city_date" x-model="labelCityDate" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-medium">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Jabatan Penandatangan</label>
                            <input type="text" name="label_signer_title" x-model="labelSignerTitle" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-bold">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Kepala Sekolah & Gelar</label>
                            <input type="text" name="principal_name" x-model="principalName" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-bold" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">NIP Kepala Sekolah</label>
                            <input type="text" name="principal_nip" x-model="principalNip" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-mono" required>
                        </div>

                        <!-- Upload Logo Khusus Label Meja -->
                        <div class="border border-slate-200 bg-slate-50 p-3 rounded-lg flex items-center space-x-3">
                            <div class="w-12 h-12 border border-slate-300 rounded bg-white flex items-center justify-center overflow-hidden shrink-0">
                                <template x-if="labelLogoPreview"><img :src="labelLogoPreview" class="max-h-10 max-w-10 object-contain"></template>
                                <template x-if="!labelLogoPreview"><span class="text-[9px] text-slate-400">Kosong</span></template>
                            </div>
                            <div class="flex-1 space-y-1">
                                <label class="block font-bold text-slate-800 text-[11px]">Upload Logo Label</label>
                                <input type="file" name="label_logo" accept="image/*" @change="handleLabelLogo" class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-900 file:text-white cursor-pointer">
                            </div>
                        </div>

                        <!-- Upload Stempel / Tanda Tangan -->
                        <div class="border border-slate-200 bg-slate-50 p-3 rounded-lg flex items-center space-x-3">
                            <div class="w-12 h-12 border border-slate-300 rounded bg-white flex items-center justify-center overflow-hidden shrink-0">
                                <template x-if="labelStampPreview"><img :src="labelStampPreview" class="max-h-10 max-w-10 object-contain"></template>
                                <template x-if="!labelStampPreview"><span class="text-[9px] text-slate-400">Kosong</span></template>
                            </div>
                            <div class="flex-1 space-y-1">
                                <label class="block font-bold text-slate-800 text-[11px]">Upload Stempel & TTD</label>
                                <input type="file" name="label_stamp" accept="image/*" @change="handleLabelStamp" class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-900 file:text-white cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Format stiker meja sesuai standar presisi</span>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs px-5 py-2.5 rounded shadow transition cursor-pointer">
                            Simpan Pengaturan Label Meja
                        </button>
                    </div>
                </div>

                <!-- Kolom Kanan: Pratinjau Langsung (Live Preview) Label Meja -->
                <div class="lg:col-span-5 space-y-3">
                    <div class="bg-slate-900 text-white p-3 rounded-xl flex items-center justify-between text-xs">
                        <span class="font-bold flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-400 inline-block animate-pulse"></span>
                            <span>Pratinjau Langsung Label Meja</span>
                        </span>
                        <a href="{{ route('print.desk-labels') }}" target="_blank" class="bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-semibold px-2.5 py-1 rounded transition">
                            ?ñ®Ô∏?Buka Cetak
                        </a>
                    </div>

                    <!-- Kotak Pratinjau Visual Fisik -->
                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 flex justify-center sticky top-20">
                        <div class="border-[2px] border-black p-3 bg-white text-black shadow-md flex flex-col justify-between" style="width: 80mm; min-height: 84mm;">
                            <div>
                                <div class="flex items-center pb-1">
                                    <div class="w-12 h-12 flex items-center justify-center shrink-0 pr-1">
                                        <template x-if="labelLogoPreview"><img :src="labelLogoPreview" alt="Logo" class="max-h-12 max-w-12 object-contain"></template>
                                        <template x-if="!labelLogoPreview"><div class="w-10 h-10 border border-black flex items-center justify-center text-[6pt] font-bold">LOGO</div></template>
                                    </div>
                                    <div class="flex-1 text-center leading-tight">
                                        <div class="font-black text-[8.5pt] uppercase tracking-wide text-black" x-text="labelHeader1"></div>
                                        <div class="font-extrabold text-[7.5pt] uppercase tracking-tight text-black mt-0.5" x-text="labelHeader2"></div>
                                        <div class="font-black text-[9.5pt] uppercase tracking-wide text-black mt-0.5" x-text="labelSchoolName"></div>
                                        <div class="text-[6.5pt] text-slate-800 mt-0.5" x-text="labelSchoolAddress"></div>
                                    </div>
                                </div>
                                <div class="border-b-2 border-black mb-2"></div>

                                <div class="space-y-1.5 text-[8pt] font-bold text-black px-0.5">
                                    <div class="flex items-center">
                                        <span class="w-24 shrink-0">Nomor Peserta</span><span class="w-3 text-center shrink-0">:</span>
                                        <span class="font-mono font-black text-[8.5pt]">7001</span>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="w-24 shrink-0">Nama Peserta</span><span class="w-3 text-center shrink-0">:</span>
                                        <div class="flex-1 border-2 border-black py-0.5 px-2 text-center font-black uppercase text-[8pt] truncate bg-white">
                                            ABDULLAH AL GHAZALI
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="w-24 shrink-0">Kelas / Ruang</span><span class="w-3 text-center shrink-0">:</span>
                                        <span>VII A/ 1</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end pt-1">
                                <div class="text-center text-[6.5pt] relative w-40 leading-tight">
                                    <p class="font-medium text-slate-800" x-text="labelCityDate"></p>
                                    <p class="font-bold text-black" x-text="labelSignerTitle || ('Kepala ' + (labelSchoolName || name))"></p>
                                    <div class="h-8 relative flex items-center justify-center my-0.5">
                                        <template x-if="labelStampPreview"><img :src="labelStampPreview" alt="Stempel" class="max-h-10 w-auto object-contain"></template>
                                    </div>
                                    <p class="font-bold underline text-black text-[7pt]" x-text="principalName"></p>
                                    <p class="font-mono text-[6pt] text-slate-700">NIP. <span x-text="principalNip"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- MODUL 2: PENGATURAN KARTU PESERTA UJIAN -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'card'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Kolom Kiri: Form Input Kartu Peserta -->
                <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                    <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Form Pengaturan Kartu Peserta Ujian</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Data ini yang tercetak pada kepala kartu peserta ujian.</p>
                        </div>
                        <span class="text-[10px] font-bold bg-blue-100 text-blue-800 px-2.5 py-1 rounded">Format Gambar 1</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 1 Kartu (Judul Ujian)</label>
                            <input type="text" name="card_header_line_1" x-model="cardHeader1" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-bold focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 2 Kartu (Sub Judul Ujian)</label>
                            <input type="text" name="card_header_line_2" x-model="cardHeader2" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-bold focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 3 Kartu (Nama Sekolah)</label>
                            <input type="text" name="card_school_name" x-model="cardSchoolName" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-black focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Baris 4 Kartu (Alamat Sekolah)</label>
                            <input type="text" name="card_school_address" x-model="cardSchoolAddress" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Upload Logo Khusus Kartu -->
                        <div class="sm:col-span-2 border border-slate-200 bg-slate-50 p-3 rounded-lg flex items-center space-x-3">
                            <div class="w-14 h-14 border border-slate-300 rounded bg-white flex items-center justify-center overflow-hidden shrink-0">
                                <template x-if="cardLogoPreview"><img :src="cardLogoPreview" class="max-h-12 max-w-12 object-contain"></template>
                                <template x-if="!cardLogoPreview"><span class="text-[9px] text-slate-400">Kosong</span></template>
                            </div>
                            <div class="flex-1 space-y-1">
                                <label class="block font-bold text-slate-800 text-[11px]">Upload Logo Kartu Peserta Ujian</label>
                                <input type="file" name="card_logo" accept="image/*" @change="handleCardLogo" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-slate-900 file:text-white cursor-pointer">
                                <p class="text-[10px] text-slate-500">Format file: PNG/JPG/SVG transparan (Maks. 2MB)</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Cuma memuat data peserta & pas foto</span>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs px-5 py-2.5 rounded shadow transition cursor-pointer">
                            Simpan Pengaturan Kartu Peserta
                        </button>
                    </div>
                </div>

                <!-- Kolom Kanan: Pratinjau Langsung (Live Preview) Kartu Peserta -->
                <div class="lg:col-span-5 space-y-3">
                    <div class="bg-slate-900 text-white p-3 rounded-xl flex items-center justify-between text-xs">
                        <span class="font-bold flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-400 inline-block animate-pulse"></span>
                            <span>Pratinjau Langsung Kartu Peserta</span>
                        </span>
                        <a href="{{ route('print.student-cards') }}" target="_blank" class="bg-slate-800 hover:bg-slate-700 text-white text-[11px] font-semibold px-2.5 py-1 rounded transition border border-slate-700">
                            ?ñ®Ô∏?Buka Cetak
                        </a>
                    </div>

                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 flex justify-center sticky top-20">
                        <div class="border-[2.5px] border-black p-3 bg-white text-black shadow-md flex flex-col justify-between" style="width: 76mm; min-height: 122mm;">
                            <div>
                                <div class="flex items-center pb-2">
                                    <div class="w-14 h-14 flex items-center justify-center shrink-0 pr-1">
                                        <template x-if="cardLogoPreview"><img :src="cardLogoPreview" alt="Logo" class="max-h-14 max-w-14 object-contain"></template>
                                        <template x-if="!cardLogoPreview"><div class="w-12 h-12 border border-black flex items-center justify-center text-[7pt] font-bold">LOGO</div></template>
                                    </div>
                                    <div class="flex-1 text-center leading-tight">
                                        <div class="font-extrabold text-[8pt] uppercase tracking-tight text-black" x-text="cardHeader1"></div>
                                        <div class="font-extrabold text-[8pt] uppercase tracking-tight text-black mt-0.5" x-text="cardHeader2"></div>
                                        <div class="font-black text-[9.5pt] uppercase tracking-wide text-black mt-0.5" x-text="cardSchoolName"></div>
                                        <div class="text-[7pt] text-slate-800 mt-0.5" x-text="cardSchoolAddress"></div>
                                    </div>
                                </div>
                                <div class="border-b-[3px] border-black mb-2.5"></div>

                                <div class="text-[8.5pt] font-bold text-black space-y-1 px-1">
                                    <div class="flex"><span class="w-28">Nomor Peserta</span><span class="w-3 text-center">:</span><span>7001</span></div>
                                    <div class="flex"><span class="w-28">Kelas</span><span class="w-3 text-center">:</span><span>VII A</span></div>
                                    <div class="flex"><span class="w-28">Ruang</span><span class="w-3 text-center">:</span><span>1</span></div>
                                </div>

                                <div class="my-2.5 border-2 border-black text-center bg-white">
                                    <div class="border-b border-black py-0.5 text-[8pt] font-bold">Nama Peserta :</div>
                                    <div class="py-1 px-2 font-black text-[9pt] uppercase tracking-wider">ABDULLAH AL GHAZALI</div>
                                </div>
                            </div>

                            <div class="flex justify-center pb-1 mt-2">
                                <div class="w-24 h-32 border-2 border-black flex items-center justify-center bg-white overflow-hidden p-1">
                                    <svg class="w-full h-full text-blue-500" viewBox="0 0 100 120" fill="currentColor">
                                        <ellipse cx="50" cy="35" rx="22" ry="28" fill="#3B82F6" stroke="#000000" stroke-width="2"/>
                                        <path d="M 12 115 C 12 75, 25 65, 50 65 C 75 65, 88 75, 88 115 Z" fill="#3B82F6" stroke="#000000" stroke-width="2"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- MODUL 3: PENGATURAN KOP DOKUMEN RESMI (Daftar Hadir, Berita Acara, Denah) -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'official'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Kolom Kiri: Form Input Kop Dokumen Resmi -->
                <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                    <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Form Pengaturan Kop Resmi Dokumen</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Digunakan pada Berita Acara, Daftar Hadir, Denah Ruang & Banner Pintu.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kop Baris 1 (Pemerintah Provinsi / Yayasan)</label>
                            <input type="text" name="header_line_1" x-model="header1" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-medium">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kop Baris 2 (Dinas Pendidikan / Kemenag)</label>
                            <input type="text" name="header_line_2" x-model="header2" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-medium">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-slate-700 mb-1">Nama Resmi Satuan Pendidikan / Sekolah</label>
                            <input type="text" name="name" x-model="name" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-bold focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">NPSN</label>
                            <input type="text" name="npsn" x-model="npsn" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-mono focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kode Pos</label>
                            <input type="text" name="postal_code" x-model="postalCode" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-mono focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                            <input type="text" name="address" x-model="address" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kecamatan</label>
                            <input type="text" name="subdistrict" x-model="subdistrict" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kabupaten / Kota</label>
                            <input type="text" name="regency" x-model="regency" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Provinsi</label>
                            <input type="text" name="province" x-model="province" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone" x-model="phone" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Email Resmi</label>
                            <input type="email" name="email" x-model="email" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Website</label>
                            <input type="text" name="website" x-model="website" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Upload Logo Kiri (Pemda) -->
                        <div class="border border-slate-200 bg-slate-50 p-3 rounded-lg space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-800 text-[11px]">Logo Kiri (Pemda / Yayasan)</span>
                                <label class="flex items-center space-x-1 cursor-pointer">
                                    <input type="checkbox" name="show_logo_left" x-model="showLeft" class="rounded text-blue-600 focus:ring-blue-500">
                                    <span class="text-[10px] text-slate-600">Tampilkan</span>
                                </label>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-10 h-10 border border-slate-300 rounded bg-white flex items-center justify-center overflow-hidden shrink-0">
                                    <template x-if="logoLeftPreview"><img :src="logoLeftPreview" class="max-h-8 max-w-8 object-contain"></template>
                                </div>
                                <input type="file" name="logo_left" accept="image/*" @change="handleLogoLeft" class="block w-full text-[10px] text-slate-500 file:mr-1.5 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-slate-900 file:text-white cursor-pointer">
                            </div>
                        </div>

                        <!-- Upload Logo Kanan (Tut Wuri) -->
                        <div class="border border-slate-200 bg-slate-50 p-3 rounded-lg space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-800 text-[11px]">Logo Kanan (Tut Wuri / Sekolah)</span>
                                <label class="flex items-center space-x-1 cursor-pointer">
                                    <input type="checkbox" name="show_logo_right" x-model="showRight" class="rounded text-blue-600 focus:ring-blue-500">
                                    <span class="text-[10px] text-slate-600">Tampilkan</span>
                                </label>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-10 h-10 border border-slate-300 rounded bg-white flex items-center justify-center overflow-hidden shrink-0">
                                    <template x-if="logoRightPreview"><img :src="logoRightPreview" class="max-h-8 max-w-8 object-contain"></template>
                                </div>
                                <input type="file" name="logo_right" accept="image/*" @change="handleLogoRight" class="block w-full text-[10px] text-slate-500 file:mr-1.5 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-slate-900 file:text-white cursor-pointer">
                            </div>
                        </div>

                        <!-- Pejabat Penandatangan Dokumen Resmi -->
                        <div class="sm:col-span-2 pt-2 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Nama Kepala Sekolah & Gelar</label>
                                <input type="text" name="principal_name" x-model="principalName" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-medium" required>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">NIP Kepala Sekolah</label>
                                <input type="text" name="principal_nip" x-model="principalNip" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500 font-mono" required>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Kop resmi dinas dengan garis ganda tebal-tipis</span>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs px-5 py-2.5 rounded shadow transition cursor-pointer">
                            Simpan Pengaturan Kop Dokumen
                        </button>
                    </div>
                </div>

                <!-- Kolom Kanan: Pratinjau Langsung (Live Preview) Kop Dokumen Resmi -->
                <div class="lg:col-span-5 space-y-3">
                    <div class="bg-slate-900 text-white p-3 rounded-xl flex items-center justify-between text-xs">
                        <span class="font-bold flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-400 inline-block animate-pulse"></span>
                            <span>Pratinjau Langsung Kop Dokumen</span>
                        </span>
                        <a href="{{ route('print.official-report') }}" target="_blank" class="bg-slate-800 hover:bg-slate-700 text-white text-[11px] font-semibold px-2.5 py-1 rounded transition border border-slate-700">
                            ?ñ®Ô∏?Buka Cetak
                        </a>
                    </div>

                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 sticky top-20">
                        <div class="border-2 border-black p-4 bg-white rounded shadow-sm">
                            <div class="border-b-2 border-black pb-2">
                                <div class="flex items-center justify-between text-center relative">
                                    <div class="w-14 h-14 flex items-center justify-center shrink-0">
                                        <template x-if="showLeft && logoLeftPreview"><img :src="logoLeftPreview" alt="Logo Kiri" class="max-h-14 max-w-14 object-contain"></template>
                                        <template x-if="showLeft && !logoLeftPreview"><div class="w-12 h-12 border border-black flex items-center justify-center text-[6pt] font-bold">LOGO</div></template>
                                    </div>
                                    <div class="flex-1 px-2 leading-tight">
                                        <h3 class="text-[8pt] font-semibold uppercase text-black" x-text="header1"></h3>
                                        <h4 class="text-[8pt] font-semibold uppercase text-black" x-text="header2"></h4>
                                        <h1 class="text-[10pt] font-extrabold uppercase text-black mt-0.5" x-text="name"></h1>
                                        <p class="text-[6.5pt] text-black mt-0.5"><span x-text="address"></span>, Kec. <span x-text="subdistrict"></span>, <span x-text="regency"></span> - NPSN: <span x-text="npsn"></span></p>
                                        <p class="text-[6pt] text-black">Telp: <span x-text="phone"></span> | Email: <span x-text="email"></span></p>
                                    </div>
                                    <div class="w-14 h-14 flex items-center justify-center shrink-0">
                                        <template x-if="showRight && logoRightPreview"><img :src="logoRightPreview" alt="Logo Kanan" class="max-h-14 max-w-14 object-contain"></template>
                                        <template x-if="showRight && !logoRightPreview"><div class="w-12 h-12 border border-black flex items-center justify-center text-[6pt] font-bold">TUT WURI</div></template>
                                    </div>
                                </div>
                                <div class="mt-1 border-b border-black"></div>
                            </div>
                            <div class="text-center py-4 text-xs font-bold text-slate-800">
                                [ AREA NASKAH RESMI BERITA ACARA / DAFTAR HADIR ]
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- MODUL 4: PENGATURAN KARTU PANITIA & PENGAWAS (ID Card Lanyard B2) -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'proctor'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Kolom Kiri: Form Input Kartu Pengawas -->
                <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                    <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Form Pengaturan ID Card Panitia & Pengawas</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Format kartu pengenal (ID Card lanyard) resmi untuk seluruh panitia.</p>
                        </div>
                        <span class="text-[10px] font-bold bg-slate-900 text-white px-2.5 py-1 rounded">Standar B2 Lanyard</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Header Atas ID Card</label>
                            <input type="text" name="idcard_header_line_1" x-model="idcardHeader1" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-bold focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Sub Title / Tahun Ajaran</label>
                            <input type="text" name="idcard_sub_title" x-model="idcardSubTitle" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-slate-700 mb-1">Nama Satuan Pendidikan pada ID Card</label>
                            <input type="text" name="idcard_school_name" x-model="idcardSchoolName" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-bold focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Ketua Panitia (Penandatangan ID Card)</label>
                            <input type="text" name="committee_leader_name" x-model="committeeName" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-medium focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">NIP Ketua Panitia</label>
                            <input type="text" name="committee_leader_nip" x-model="committeeNip" class="w-full border border-slate-300 rounded px-3 py-2 text-slate-900 font-mono focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <!-- Upload Logo ID Card -->
                        <div class="sm:col-span-2 border border-slate-200 bg-slate-50 p-3 rounded-lg flex items-center space-x-3">
                            <div class="w-12 h-12 border border-slate-300 rounded bg-white flex items-center justify-center overflow-hidden shrink-0">
                                <template x-if="idcardLogoPreview"><img :src="idcardLogoPreview" class="max-h-10 max-w-10 object-contain"></template>
                                <template x-if="!idcardLogoPreview"><span class="text-[9px] text-slate-400">Kosong</span></template>
                            </div>
                            <div class="flex-1 space-y-1">
                                <label class="block font-bold text-slate-800 text-[11px]">Upload Logo Khusus ID Card</label>
                                <input type="file" name="idcard_logo" accept="image/*" @change="handleIdcardLogo" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-slate-900 file:text-white cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Format ID Card portrait B2</span>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs px-5 py-2.5 rounded shadow transition cursor-pointer">
                            Simpan Pengaturan ID Card
                        </button>
                    </div>
                </div>

                <!-- Kolom Kanan: Pratinjau Langsung (Live Preview) ID Card B2 -->
                <div class="lg:col-span-5 space-y-3">
                    <div class="bg-slate-900 text-white p-3 rounded-xl flex items-center justify-between text-xs">
                        <span class="font-bold flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-400 inline-block animate-pulse"></span>
                            <span>Pratinjau Langsung ID Card</span>
                        </span>
                        <a href="{{ route('print.proctor-cards') }}" target="_blank" class="bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-semibold px-2.5 py-1 rounded transition">
                            ?ñ®Ô∏?Buka Cetak
                        </a>
                    </div>

                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 flex justify-center sticky top-20">
                        <div class="border-2 border-black rounded-lg overflow-hidden flex flex-col justify-between bg-white text-black shadow-md" style="width: 60mm; height: 95mm;">
                            <!-- Header ID Card -->
                            <div class="bg-slate-900 text-white p-2 text-center border-b border-black">
                                <div class="flex items-center justify-center space-x-1 mb-0.5">
                                    <template x-if="idcardLogoPreview"><img :src="idcardLogoPreview" class="max-h-5 max-w-5 object-contain"></template>
                                    <p class="text-[6.5pt] font-semibold tracking-wider uppercase text-blue-400" x-text="idcardHeader1"></p>
                                </div>
                                <h3 class="text-[8pt] font-bold uppercase tracking-tight" x-text="idcardSchoolName"></h3>
                                <p class="text-[6pt] text-slate-300" x-text="idcardSubTitle"></p>
                            </div>

                            <!-- Body ID Card -->
                            <div class="p-2 flex flex-col items-center text-center flex-1 justify-center space-y-1.5">
                                <div class="w-14 h-18 border-2 border-black flex flex-col items-center justify-center bg-slate-100 text-slate-500 rounded">
                                    <span class="text-[7pt] font-bold">FOTO</span>
                                </div>
                                <div>
                                    <h2 class="text-[8pt] font-bold uppercase text-slate-900">Ahmad Fauzi, S.Pd.</h2>
                                    <p class="font-mono text-[6.5pt] text-slate-600">NIP: 19810415 200604 1 012</p>
                                </div>
                                <div class="px-2.5 py-0.5 bg-slate-900 text-white font-bold text-[7pt] uppercase tracking-wider rounded border border-black">
                                    PENGAWAS UJIAN
                                </div>
                            </div>

                            <!-- Footer ID Card -->
                            <div class="p-1.5 border-t border-black bg-slate-50 flex items-center justify-between text-[6pt]">
                                <div class="text-left">
                                    <p class="text-[5.5pt] text-slate-500">KODE ID:</p>
                                    <p class="font-mono font-bold">PUSAKA-001</p>
                                </div>
                                <div class="text-center">
                                    <p class="font-semibold">Ketua Panitia,</p>
                                    <div class="h-3"></div>
                                    <p class="font-bold underline" x-text="committeeName"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
