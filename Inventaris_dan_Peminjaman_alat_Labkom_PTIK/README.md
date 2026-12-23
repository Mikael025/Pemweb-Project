# Inventaris dan Peminjaman Alat Labkom PTIK

Aplikasi web berbasis Laravel untuk mengelola inventaris, data kategori, lokasi laboratorium (Lab), pengajuan peminjaman multi-alat, pengembalian sebagian (partial return), hingga penerbitan **Surat Bebas Lab (BL-11)** di Laboratorium Komputer PTIK.

## Fitur Utama

1. **Manajemen Inventaris**:
   - Pencatatan detail barang (kode, nama, merek/model, tahun pembelian).
   - Rincian kondisi barang secara spesifik: Jumlah **Baik**, **Kurang Baik**, dan **Rusak** (dengan total otomatis).
   - Pencarian berdasarkan nama/kode dan filter berdasarkan Kategori serta Lokasi (Lab).
   - **Fitur Foto Inventaris**: Pengunggahan foto alat dengan keterangan opsional untuk dokumentasi visual barang.

2. **Manajemen Kategori & Lokasi**:
   - Pengelompokan alat berdasarkan kategori.
   - Manajemen ruangan laboratorium (Lab) beserta keterangan gedung/lantai.

3. **Peminjaman & Pengembalian Alat (Multi-Alat & Pengembalian Sebagian)**:
   - **Peminjaman Multi-Alat**: Pengguna dapat meminjam beberapa jenis alat sekaligus dalam satu kali pengajuan peminjaman.
   - Validasi stok otomatis: ketersediaan unit kondisi **Baik** dan **Kurang Baik**, serta validasi rentang tanggal pinjam dan kembali.
   - **Pengembalian Sebagian (Partial Return) & Event Log (`peminjaman_returns`)**: Petugas dapat mengembalikan barang secara bertahap (sebagian atau seluruhnya), mencatat kondisi saat diterima (**Baik**, **Kurang Baik**, **Rusak**), mencatat catatan per item, serta melihat riwayat log pengembalian secara transparan.

4. **Surat Bebas Lab (BL-11)**:
   - Penerbitan surat keterangan bebas tanggungan alat laboratorium bagi mahasiswa/peminjam.
   - Input manual data pemohon (**Nama**, **NIM**, **Alamat**, dan **Catatan**).
   - Penomoran surat otomatis berformat resmi lab (`BL-11/LABKOM-PTIK/[ROM_BULAN]/[TAHUN]/[NOMOR_URUT]`).
   - Halaman **Preview & Cetak Surat** resmi dengan kop surat, isi pernyataan, dan tanda tangan penandatangan yang mendukung format cetak/PDF bersih via browser (`@media print`).

5. **Autentikasi & Hak Akses (RBAC)**:
   - Berbasis *Spatie Laravel Permission*.
   - Peran (Roles): **Admin**, **Teknisi**, dan **Staff**.

---

## Prasyarat (Prerequisites)

Pastikan perangkat Anda telah terinstal:
- **PHP** >= 8.2 (Disarankan PHP 8.3 / 8.4)
- **Composer**
- **Node.js & npm** (opsional untuk asset bundling)
- **MySQL / MariaDB** (atau SQLite untuk development lokal)

---

## Langkah Instalasi

1. **Clone Repository & Masuk ke Direktori Proyek**:
   ```bash
   git clone https://github.com/Mikael025/Pemweb-Project.git
   cd Inventaris_dan_Peminjaman_alat_Labkom_PTIK
   ```

2. **Install Dependensi PHP (Composer)**:
   ```bash
   composer install
   ```

3. **Salin File Konfigurasi Environment (`.env`)**:
   ```bash
   copy .env.example .env
   ```
   *(Atau `cp .env.example .env` di Linux/macOS)*

4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database**:
   Buka file `.env` dan sesuaikan koneksi database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_inventaris_labkom
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan Migrasi Database dan Seeder (Termasuk Inventaris & Role)**:
   Perintah ini akan membuat seluruh tabel, mendefinisikan permission & role, mengisi data seeder inventaris, serta membuat akun demo bawaan:
   ```bash
   php artisan migrate:fresh --seed
   ```

---

## Akun Demo Bawaan (Default Credentials)

Setelah menjalankan seeder, Anda dapat masuk menggunakan salah satu akun berikut (password untuk semua akun: `password`):

| Peran (Role) | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@labkom.test` | `password` |
| **Teknisi** | `teknisi@labkom.test` | `password` |
| **Staff** | `staff@labkom.test` | `password` |

---

## Cara Menjalankan Aplikasi

1. **Jalankan Laravel Development Server**:
   ```bash
   php artisan serve
   ```
2. Buka browser dan akses URL:
   `http://127.0.0.1:8000`

---

## Pengujian (Testing)

Untuk menjalankan seluruh unit dan feature tests (menggunakan SQLite in-memory):
```bash
php artisan test
```
