# DESIGN DIRECTION - PUSAKA (Pusat Sistem Kendali Asesmen)

## 1. Identity & Purpose
- **Nama Produk**: PUSAKA (Pusat Sistem Kendali Asesmen)
- **Logo Brand**: Perisai Keamanan Asesmen (Graduation Cap + Shield + Neon Cyan Orbital + Golden Amber Tassel)
- **Tujuan**: Platform web administrasi ujian dan asesmen sekolah/lembaga serba otomatis (*"Sekali input, semua beres"*).
- **Target Pengguna**: Panitia Ujian, Wakil Kepala Sekolah Bidang Kurikulum, Guru Pengawas, Operator Sekolah.
- **Karakter Visual**: Modern, Berwibawa, Rapi, Human-Crafted, Berorientasi Data Presisi (*High Data Density*), Estetik Tanpa Cliché AI.

## 2. Anti-Slop Dials
- **ENERGY: 2 (Vibrant & Purposeful)** - Antarmuka modern dengan identitas kuat dari logo PUSAKA, aksen cobalt & cyan presisi, tanpa gradien generik ungu-pink, tanpa partikel mengambang.
- **RHYTHM: 2 (Structured with Functional Breaks)** - Tata letak berstruktur rapi berbasis kartu fungsional, pembagian langkah alur kerja yang intuitif (Langkah 1, 2, 3), dan kontras visual yang matang.
- **MOTION: 1 (Functional Minimalist)** - Transisi lembut hanya untuk feedback interaksi (modal, tooltip status, tab switching); tanpa animasi dekoratif bounce atau floating.

## 3. Palet Warna (Diturunkan dari Logo Resmi PUSAKA)
- **Primary Core**: Deep Navy & Midnight Slate (`#0B0F19`, `#0F172A`, `#1E293B`) - Untuk header institusi, hierarki teks utama, dan landasan kerja berwibawa.
- **Brand Royal Cobalt**: Sapphire Blue (`#1D4ED8`, `#2563EB`, `#3B82F6`) - Warna primer topi toga dan badan perisai logo. Digunakan untuk tombol utama, sorotan aktif, dan identitas brand.
- **Accent Electric Cyan**: Precision Cyan / Sky (`#0284C7`, `#0EA5E9`, `#38BDF8`, `#E0F2FE`) - Warna cincin orbit logo. Digunakan untuk indikator otomasi aktif, status sukses, dan tag penanda khusus.
- **Warm Accent**: Golden Amber Tassel (`#D97706`, `#F59E0B`, `#FEF3C7`) - Aksen rumbai toga logo. Digunakan untuk peringatan perhatian, generator batch, dan highlight penting.
- **Surface & Background**: Pure White (`#FFFFFF`) dan Soft Ice Slate (`#F8FAFC`, `#F1F5F9`) dengan garis batas presisi (`#E2E8F0` / `#CBD5E1`).
- **Print Palette**: Pure Black (`#000000`) dan Pure White (`#FFFFFF`) dengan garis batas presisi untuk dokumen cetak fisik hemat tinta dan tajam.

## 4. Tipografi
- **Antarmuka Utama**: `Plus Jakarta Sans` / `Inter`, sans-serif bersih dengan keterbacaan tinggi pada teks data dan angka.
- **Nomor Peserta & Meja**: Monospace (`JetBrains Mono` / `ui-monospace`) untuk nomor ujian, NISN, dan kode ruang agar karakter angka tidak ambigu.
- **Dokumen Cetak Resmi**: Arial / Times New Roman standar surat dinas untuk Kop Dokumen dan Berita Acara resmi.

## 5. Craftsmanship & Anti-AI Visual Standards
- Menghindari cliché desain AI: tidak ada gradien ungu-pink generik, tidak ada glow berlebihan di semua komponen, tidak ada radius pil bulat berlebihan pada semua tombol.
- Setiap tombol dan kontrol memiliki fungsi nyata yang dapat dioperasikan.
- Komposisi layout memiliki ruang bernapas teratur, hierarki tipografi tegas, dan micro-interaction yang responsif.
