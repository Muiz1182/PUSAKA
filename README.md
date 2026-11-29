# PUSAKA — Pusat Sistem Kendali Asesmen

<p align="center">
  <strong>Sistem Manajemen & Otomasi Administrasi Asesmen Sekolah Terpadu</strong><br>
  <em>Dirancang untuk Asesmen Sumatif Akhir Semester (ASAS), Asesmen Sumatif Tengah Semester (ASTS), dan Asesmen Akhir Jenjang.</em>
</p>

---

## 📌 Tentang PUSAKA

**PUSAKA (Pusat Sistem Kendali Asesmen)** adalah platform web modern berbasis Laravel yang dibangun khusus untuk mengotomasi seluruh alur kerja operasional kepanitiaan ujian sekolah. Sistem ini menyelesaikan kendala administratif yang rumit dan memakan waktu: mulai dari penataan kursi silang antar-kelas, penjadwalan rolling pengawas bebas bentrok, hingga pencetakan dokumen resmi siap cetak (*print-ready*) dengan standarisasi kertas **F4 / Folio**.

---

## ✨ Fitur Unggulan

### 1. 👥 Manajemen Peserta Siswa & Impor Cepat
- Impor data murid fleksibel via **Upload File** (`.xlsx`, `.csv`, `.txt`) atau langsung **Copy-Paste** dari spreadsheet Excel.
- Validasi data otomatis (NIS, NISN, Nama, Jenis Kelamin, Kelas).
- Pengelompokan rombongan belajar dinamis (misal: Kelas VII-A s/d VII-H, VIII-A s/d VIII-H, IX-A s/d IX-H).

### 2. 🏛️ Pengaturan Ruang Ujian & Denah Meja Fleksibel
- Konfigurasi jumlah ruangan bebas tanpa batasan (skala 5, 10, 20, 23 ruang atau lebih).
- Pengaturan kapasitas per ruangan (misal: 20 siswa = 10 meja ganda / 20 meja tunggal).
- Dilengkapi fitur *Batch Generator* untuk membuat puluhan ruangan secara instan.

### 3. ⚙️ Mesin Otomasi Distribusi Kursi (*Interleaved Seating Engine*)
- Mengacak dan menyusun posisi duduk siswa dengan strategi **Campur Silang Antar-Kelas** (contoh: siswa Kelas 7 dan Kelas 8 duduk berdampingan) untuk menjaga integritas ujian.
- Pencegahan siswa satu kelas duduk bersebelahan.

### 4. 📋 Jadwal Asesmen & Sistem Kode Pengawas Ruang
- **Sistem Kode Pengawas (01, 02, 03...)**: Memudahkan penataan penugasan ruangan tanpa tampilan tabel berantakan akibat nama pengawas yang panjang.
- Impor pengawas cepat dengan 4 data inti: `[Nama Lengkap & Gelar] [NIP] [Jabatan] [Kode]`.
- Penomoran kode otomatis jika kolom kode dikosongkan.
- **Otomasi Rolling Pengawas**: Algoritma penjadwalan cerdas yang menjamin pemerataan beban tugas, mencegah bentrok jadwal pada jam yang sama, dan menghindari guru mengawas mata pelajaran yang diampunya.
- Ekspor spreadsheet rekapitulasi data guru & matriks tugas penugasan.

### 5. 🖨️ Hub Dokumen Administrasi Cetak Resmi (Standar F4 / Folio)
Semua lembar kerja didesain presisi mengikuti format dinas pendidikan dan difokuskan pada kertas **F4 / Folio (215 × 330 mm)** dengan toolbar interaktif untuk memilih ukuran kertas dan toggle orientasi (*Landscape / Portrait*):
- **Kartu Peserta Ujian**: Grid rapi 9 kartu per lembar F4 (3 × 3) hemat kertas.
- **Berita Acara & Daftar Hadir Peserta (2-in-1)**: Format F4 Landscape berdampingan (sisi kiri Berita Acara, sisi kanan Presensi Siswa) per kelas per ruangan.
- **Daftar Hadir Pengawas Ruang**: Format F4 Portrait resmi lengkap dengan kolom tanda tangan bertingkat.
- **Matriks Jadwal Pengawas 23 Ruang**: Format F4 Landscape dengan sel kode tebal dan tabel **Legenda Kode Pengawas** yang terurut rapi vertikal per kolom.
- **Denah Ruang & Label Tempelan Meja**: Visualisasi denah ruangan berkode warna per jenjang kelas dan label meja siap tempel.

---

## 🛠️ Tech Stack

- **Backend Framework**: [Laravel 12](https://laravel.com) (PHP 8.2+)
- **Frontend / Styling**: [Tailwind CSS v4](https://tailwindcss.com), [Blade Components](https://laravel.com/docs/blade), [Alpine.js](https://alpinejs.dev)
- **Asset Bundler**: [Vite](https://vitejs.dev)
- **Database**: PostgreSQL / MySQL / SQLite (Didukung penuh oleh Laravel Eloquent)
- **Spreadsheet Processing**: PhpSpreadsheet & Native CSV Stream Parsers

---

## 🚀 Panduan Instalasi Lokal

### 1. Prasyarat Sistem
Pastikan perangkat Anda telah terpasang:
- PHP >= 8.2 dengan ekstensi (`pdo`, `mbstring`, `gd`, `zip`, `xml`)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) (versi 18 atau lebih baru) & NPM
- Database Server (PostgreSQL / MySQL) atau SQLite

### 2. Kloning Repositori
```bash
git clone https://github.com/Muiz1182/PUSAKA.git
cd PUSAKA
```

### 3. Pasang Dependensi
```bash
# Pasang dependensi PHP
composer install

# Pasang dependensi Node.js
npm install
```

### 4. Konfigurasi Lingkungan (.env)
Salin berkas contoh konfigurasi:
```bash
cp .env.example .env
```
Buka berkas `.env` dan sesuaikan koneksi database Anda, misalnya:
```env
APP_NAME=PUSAKA
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pusaka
DB_USERNAME=postgres
DB_PASSWORD=
```

### 5. Generate Application Key & Migrasi Database
```bash
php artisan key:generate
php artisan migrate --seed
```

### 6. Kompilasi Aset Frontend & Jalankan Server
Buka terminal dan jalankan:
```bash
# Terminal 1: Kompilasi frontend
npm run build
# Atau untuk mode pengembangan aktif:
# npm run dev

# Terminal 2: Jalankan web server lokal
php artisan serve
```
Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## 🔒 Keamanan & Privasi

- Seluruh data sensitif instansi, kata sandi, dan kredensial database **tidak disertakan** di dalam repositori publik ini.
- Gunakan konfigurasi lokal pada berkas `.env` masing-masing pengembang.
- Berkas cadangan (`.backup`, `.env*`, `storage/*.key`) telah dikecualikan secara ketat melalui `.gitignore`.

---

## 📄 Lisensi

Proyek PUSAKA dilisensikan di bawah [MIT License](LICENSE).
