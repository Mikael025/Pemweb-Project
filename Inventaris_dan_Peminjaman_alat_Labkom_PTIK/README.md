# Inventaris dan Peminjaman Alat Labkom PTIK

Aplikasi web berbasis Laravel untuk mengelola inventaris, data kategori, lokasi laboratorium (Lab), serta pengajuan dan pengembalian peminjaman alat di Laboratorium Komputer PTIK.

## Fitur Utama

1. **Manajemen Inventaris**:
   - Pencatatan detail barang (kode, nama, merek/model, tahun pembelian).
   - Rincian kondisi barang secara spesifik: Jumlah **Baik**, **Kurang Baik**, dan **Rusak** (dengan total otomatis).
   - Pencarian berdasarkan nama/kode dan filter berdasarkan Kategori serta Lokasi (Lab).

2. **Manajemen Kategori & Lokasi**:
   - Pengelompokan alat berdasarkan kategori.
   - Manajemen ruangan laboratorium (Lab) beserta keterangan gedung/lantai.

3. **Peminjaman & Pengembalian Alat**:
   - Pengajuan peminjaman alat oleh pengguna (Staff/Mahasiswa/Dosen).
   - Validasi stok otomatis: validasi ketersediaan unit kondisi **Baik**, peringatan unit **Kurang Baik** (yang tidak dapat dipinjam), serta validasi rentang tanggal pinjam dan kembali.
   - Fitur pemrosesan pengembalian barang (`sedang_dipinjam` $\rightarrow$ `sudah_balik`) oleh Admin/Teknisi/Staff dengan catatan pengembalian.

4. **Autentikasi & Hak Akses (RBAC)**:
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

6. **Jalankan Migrasi Database dan Seeder**:
   Perintah ini akan membuat tabel-tabel database, mendefinisikan permission & role, serta membuat akun demo bawaan:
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
