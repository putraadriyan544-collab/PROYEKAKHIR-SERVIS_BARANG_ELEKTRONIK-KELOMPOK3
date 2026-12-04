# HidayahService — Sistem Manajemen Servis HP & Elektronik

Aplikasi web berbasis Laravel untuk mengelola operasional konter servis HP dan barang elektronik secara terintegrasi, mulai dari penerimaan unit, diagnosa teknisi, persetujuan biaya oleh pelanggan, manajemen stok sparepart, *Quality Control* (QC), perhitungan komisi otomatis, hingga pelacakan status servis secara publik.

---

## Fitur Utama

### 1. Halaman Publik & Tracking
- **Landing Page & Informasi Toko**: Menampilkan informasi alamat workshop, kontak (WhatsApp, Instagram, TikTok), jam operasional, dan FAQ yang dapat dikelola langsung oleh Admin.
- **Tracking Servis (`/tracking`)**: Pelanggan dapat memantau progres perbaikan HP tanpa perlu login cukup dengan memasukkan kode servis dari struk awal.

### 2. Admin (`role:admin`)
- **Penerimaan Servis & Struk Awal**: Input data pelanggan (otomatis membuat akun baru bila belum terdaftar), merk/tipe HP, keluhan, foto kondisi awal, dan cetak struk awal.
- **Persetujuan, DP & Pengeluaran Stok**: Mencatat uang muka (DP), mewakili persetujuan pelanggan bila konfirmasi dilakukan *offline*, serta mengeluarkan/mengembalikan stok sparepart.
- **Penanganan Part Tambahan & Insiden Kerusakan**: Menyetujui/membatalkan pengajuan part tambahan, memberi label kerusakan (`KR`/`KB`/`KK`) pada laporan teknisi, serta mengeluarkan stok pengganti.
- **Penyerahan & Servis Batal**: Mencatat pelunasan, menyelesaikan servis, mencetak struk selesai, serta memproses servis yang dibatalkan (termasuk pencatatan biaya diagnosa).
- **Master Data & Pengaturan**: Manajemen akun, kategori HP (Merk & Tipe HP), stok & mutasi sparepart, riwayat harga, pengaturan persentase komisi/potongan, pengaturan metode pembayaran (QRIS & Rekening Bank), pengaturan landing page, dan cetak laporan.

### 3. Teknisi (`role:teknisi`)
- **Dashboard Tugas**: Melihat daftar unit servis yang ditugaskan.
- **Diagnosa**: Mengunggah foto hasil diagnosa, mencatat kerusakan, memilih kebutuhan sparepart, estimasi biaya, dan garansi.
- **Perbaikan & QC**: Mengerjakan perbaikan, mengajukan part tambahan atau laporan kerusakan (+ foto bukti) bila terjadi kendala, mengirim unit ke tahap QC, serta mengisi hasil uji QC.
- **Laporan Teknisi**: Memantau riwayat pekerjaan dan komisi.

### 4. Pelanggan (`role:pelanggan`)
- **Dashboard Pelanggan**: Melihat riwayat dan status unit yang sedang diservis (wajib mengganti password awal saat login pertama kali).
- **Persetujuan Biaya**: Melihat foto diagnosa dan rincian estimasi biaya, lalu menyetujui atau menolak servis maupun pengajuan part tambahan.

---

## Teknologi yang Digunakan

- **Backend**: PHP `^8.4`, Laravel Framework `^13.17`
- **Autentikasi & Hak Akses**: Laravel Breeze, Laravel Sanctum `^4.0`, Spatie Laravel Permission `^8.5`
- **Frontend**: Blade, Tailwind CSS `^4.0`, Alpine.js `^3.4`, Vite `^8.0`
- **Database**: PostgreSQL (Supabase) / MySQL / SQLite
- **Penyimpanan File**: Local Storage (pengembangan lokal) & S3-Compatible / Supabase Storage (production Vercel)

---

## Petunjuk Instalasi (Lokal)

### Prasyarat
- PHP >= 8.4 (aktifkan ekstensi `pdo_pgsql` jika menggunakan PostgreSQL/Supabase, atau `pdo_mysql` untuk MySQL)
- Composer
- Node.js & npm
- Database (MySQL / PostgreSQL / SQLite)

### Langkah Instalasi

1. **Clone repositori**
   ```bash
   git clone https://github.com/putraadriyan544-collab/PROYEKAKHIR-SERVIS_BARANG_ELEKTRONIK-KELOMPOK3.git
   cd PROYEKAKHIR-SERVIS_BARANG_ELEKTRONIK-KELOMPOK3
   ```

2. **Install dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di `.env`**
   Sesuaikan pengaturan `DB_*` dengan database lokal Anda (atau Session Pooler Supabase port `5432` jika langsung terhubung ke Supabase).

5. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```
   *(Gunakan `php artisan migrate:fresh --seed` hanya di lingkungan lokal/pengujian, jangan di database production yang sudah berisi data).*

6. **Build aset frontend & jalankan server**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi melalui `http://localhost:8000`.

### Catatan Deployment (Vercel + Supabase)
- Proyek ini sudah dilengkapi `api/index.php`, `vercel.json`, dan `.vercelignore` untuk deployment serverless di Vercel (`Output Directory: public`, `Framework Preset: Other`).
- Gunakan **Transaction Pooler (port `6543`)** untuk `DB_PORT` di Environment Variables Vercel, serta `SESSION_DRIVER=database` dan `LOG_CHANNEL=stderr`.
- Untuk penyimpanan gambar pada lingkungan serverless, atur `FILESYSTEM_DISK=s3` beserta kredensial S3 Supabase (`AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_USE_PATH_STYLE_ENDPOINT=true`).

---

## Alur Penggunaan Aplikasi

1. **Pengaturan Awal (Admin)**
   Admin menyiapkan data master (Merk & Tipe HP, Stok Sparepart), mengatur pembagian hasil di **Pengaturan Persentase**, serta mengisi metode pembayaran (QRIS / Rekening Bank) dan informasi toko di **Pengaturan Landing Page**.

2. **Penerimaan Unit (Admin)**
   Saat pelanggan datang, Admin menginput data pelanggan, tipe HP, keluhan, dan foto kondisi awal di menu **Servis → Penerimaan**, lalu mencetak **Struk Awal** yang berisi kode tracking.

3. **Pemeriksaan & Diagnosa (Teknisi)**
   Teknisi memeriksa unit pada menu **Diagnosa**, mengunggah foto kerusakan, menentukan sparepart yang dibutuhkan, serta mengisi estimasi biaya dan garansi.

4. **Persetujuan Biaya & DP (Pelanggan / Admin)**
   Pelanggan login (atau memantau via **Tracking**) untuk melihat hasil diagnosa dan menekan **Setuju** (atau diwakili Admin jika konfirmasi via WhatsApp).
   - *Jika ditolak*: Servis masuk ke menu **Servis Batal**, Admin dapat mencatat biaya diagnosa (bila ada) dan mengembalikan HP.
   - *Jika disetujui*: Admin mencatat **DP** (jika wajib DP), mengeluarkan stok sparepart dari gudang, lalu menekan **Mulai Perbaikan**.

5. **Perbaikan & Quality Control (Teknisi)**
   Teknisi mengerjakan perbaikan. Jika ditemukan kerusakan tambahan atau part rusak saat pemasangan, teknisi mengajukan **Part Tambahan** atau **Laporan Kerusakan** (+ foto bukti) untuk diproses Admin/Pelanggan. Setelah selesai, teknisi mengirim unit ke **QC Penyerahan** dan menyimpan hasil pengujian.

6. **Pelunasan & Penyerahan (Admin)**
   Admin membuka menu **Penyerahan**, mencatat sisa **Pelunasan** (total biaya dikurangi DP), menyelesaikan servis, dan mencetak **Struk Selesai**. Pendapatan toko, mutasi stok, dan komisi teknisi tercatat otomatis di menu **Laporan**.
   
link hosting :https://proyekakhir-servis-barang-elektroni.vercel.app/
