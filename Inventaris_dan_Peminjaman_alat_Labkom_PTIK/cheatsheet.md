# 📚 Ultimate Cheatsheet: Penjelasan Relasi & Kegunaan Tiap File Proyek Inventaris Labkom PTIK

Dokumen ini dirancang khusus untuk persiapan ujian akhir/praktikum mata kuliah Pemrograman Web Lanjut, mencakup **peta relasi database secara lengkap** dan **penjelasan kegunaan setiap file** di dalam proyek Laravel ini.

---

## 1. Peta Relasi Antar Tabel & Model (Eloquent Relationships)

Pemahaman relasi (cardinality) sangat penting untuk memahami bagaimana data saling terhubung:

1. **`users` ↔ `peminjaman` (One to Many)**:
   - Satu `User` (peminjam) dapat memiliki banyak pengajuan `Peminjaman`.
   - Method di Model: `User::hasMany(Peminjaman)` & `Peminjaman::belongsTo(User, 'user_id')`.

2. **`users` ↔ `peminjaman` (Penerima / One to Many)**:
   - Satu `User` (staf/admin) dapat menerima/memproses banyak pengembalian peminjaman (`diterima_oleh`).
   - Method di Model: `Peminjaman::belongsTo(User, 'diterima_oleh')`.

3. **`users` ↔ `peminjaman_returns` (One to Many)**:
   - Satu staf/admin dapat mencatat banyak event pengembalian (`diterima_oleh`).
   - Method di Model: `PeminjamanReturn::belongsTo(User, 'diterima_oleh')`.

4. **`users` ↔ `surat_bebas_lab` (One to Many)**:
   - Satu staf/admin dapat menerbitkan banyak `SuratBebasLab` (`diterbitkan_oleh`).
   - Method di Model: `SuratBebasLab::belongsTo(User, 'diterbitkan_oleh')`.

5. **`kategori` ↔ `inventaris` (One to Many)**:
   - Satu `Kategori` memiliki banyak data `inventaris` (`category_id`).
   - Method di Model: `Kategori::hasMany(inventaris, 'category_id')` & `inventaris::belongsTo(Kategori, 'category_id')`.

6. **`lokasi` ↔ `inventaris` (One to Many)**:
   - Satu `Lokasi` (Lab) mencakup banyak data `inventaris` (`location_id`).
   - Method di Model: `Lokasi::hasMany(inventaris, 'location_id')` & `inventaris::belongsTo(Lokasi, 'location_id')`.

7. **`inventaris` ↔ `inventaris_fotos` (One to Many)**:
   - Satu barang `inventaris` dapat memiliki banyak galeri foto (`inventaris_id`).
   - Method di Model: `inventaris::hasMany(InventarisFoto, 'inventaris_id')` & `InventarisFoto::belongsTo(inventaris)`.

8. **`inventaris` ↔ `peminjaman_details` (One to Many)**:
   - Satu barang `inventaris` dapat muncul di banyak detail peminjaman (`inventaris_id`).
   - Method di Model: `inventaris::hasMany(PeminjamanDetail)` & `PeminjamanDetail::belongsTo(inventaris)`.

9. **`peminjaman` ↔ `peminjaman_details` (One to Many / Header-Detail)**:
   - Satu transaksi `Peminjaman` memiliki banyak baris `PeminjamanDetail` (mendukung multi-alat).
   - Method di Model: `Peminjaman::hasMany(PeminjamanDetail, 'peminjaman_id')` & `PeminjamanDetail::belongsTo(Peminjaman)`.

10. **`peminjaman` ↔ `peminjaman_returns` (One to Many)**:
    - Satu transaksi `Peminjaman` memiliki banyak riwayat event log pengembalian (`peminjaman_id`).
    - Method di Model: `Peminjaman::hasMany(PeminjamanReturn)` & `PeminjamanReturn::belongsTo(Peminjaman)`.

11. **`peminjaman_details` ↔ `peminjaman_returns` (One to Many)**:
    - Satu baris detail peminjaman dapat memiliki beberapa event riwayat pengembalian bertahap (pengembalian sebagian).
    - Method di Model: `PeminjamanDetail::hasMany(PeminjamanReturn)` & `PeminjamanReturn::belongsTo(PeminjamanDetail)`.

---

## 2. Penjelasan Kegunaan Tiap File (Directory Reference)

### A. Direktori `app/Models/` (Eloquent Models)
- **`User.php`**: Model untuk tabel `users`. Menggunakan trait `HasRoles` dari Spatie untuk manajemen RBAC (*Role-Based Access Control*), hashing password, dan relasi autentikasi.
- **`inventaris.php`**: Model tabel `inventaris`. Menyimpan data aset alat Lab, kondisi (*qty_baik*, *qty_kurang_baik*, *qty_rusak*), serta relasi ke `category`, `location`, dan `fotos`.
- **`kategori.php`**: Model tabel `kategori`. Mengelola pengelompokan jenis barang inventaris dengan relasi `inventories()`.
- **`lokasi.php`**: Model tabel `lokasi`. Mengelola ruangan laboratorium fisik dengan relasi `inventories()`.
- **`Peminjaman.php`**: Model header tabel `peminjaman`. Mengatur transaksi peminjaman alat, status peminjaman, serta relasi ke `user`, `details`, `returns`, dan `penerima`.
- **`PeminjamanDetail.php`**: Model tabel `peminjaman_details`. Menyimpan rincian alat dan jumlah yang dipinjam dalam suatu transaksi, serta jumlah yang sudah dikembalikan (`jumlah_dikembalikan`).
- **`PeminjamanReturn.php`**: Model tabel `peminjaman_returns`. Menyimpan event log transparan untuk setiap sesi pengembalian barang (baik sebagian maupun penuh), mencatat kondisi fisik saat diterima.
- **`InventarisFoto.php`**: Model tabel `inventaris_fotos`. Menyimpan path file gambar dan keterangan opsional (*caption*) untuk galeri alat inventaris.
- **`SuratBebasLab.php`**: Model tabel `surat_bebas_lab`. Menyimpan data penerbitan Surat Keterangan Bebas Laboratorium (BL-11) untuk mahasiswa.

### B. Direktori `app/Http/Controllers/` (Controllers)
- **`Controller.php`**: Base Controller Laravel yang mewarisi fitur dasar routing dan middleware controller.
- **`AuthController.php`**: Mengelola proses autentikasi pengguna (menampilkan form login, memproses `Auth::attempt()`, regenerasi session, dan logout).
- **`InventarisController.php`**: Mengatur CRUD data inventaris, pencarian (*search*), filter kategori/lab, serta manajemen upload & hapus foto barang dengan integrasi `Storage` disk publik.
- **`KategoriController.php`**: Mengatur CRUD data kategori alat lab.
- **`LokasiController.php`**: Mengatur CRUD data lokasi/ruangan laboratorium.
- **`PeminjamanController.php`**: Mengelola alur peminjaman multi-alat, perhitungan stok sisa secara real-time, validasi stok kurang baik, dan proses pengembalian sebagian (*partial return*) dengan pencatatan event log.
- **`SuratBebasLabController.php`**: Mengelola pembuatan nomor surat otomatis berformat Romawi/Tahun (`BL-11/...`), penyimpanan data surat, serta halaman preview/cetak surat formal.

### C. Direktori `app/Http/Requests/` (Form Request Validation)
- **`LoginRequest.php`**: Memvalidasi input email dan password saat proses login.
- **`StoreKategoriRequest.php` & `UpdateKategoriRequest.php`**: Memvalidasi nama kategori (wajib unik) dan deskripsi.
- **`StoreLokasiRequest.php` & `UpdateLokasiRequest.php`**: Memvalidasi nama lab (wajib unik) dan keterangan.
- **`StoreInventarisRequest.php` & `UpdateInventarisRequest.php`**: Memvalidasi relasi kategori/lab, kode barang unik, tahun pembelian, jumlah kondisi barang dengan aturan bisnis `after()` (total minimal 1 unit), serta validasi file foto opsional (`mimes:jpeg,png,jpg,webp|max:2048`).
- **`StorePeminjamanRequest.php`**: Memvalidasi pengajuan multi-alat (`items` array), rentang tanggal valid, dan pengecekan ketersediaan stok fisik di database.

### D. Direktori `database/migrations/` (Database Schemas)
- **`0001_01_01_000000_create_users_table.php`**: Membuat tabel `users` dan *password reset tokens*.
- **`0001_01_01_000001_create_cache_table.php`**: Membuat tabel caching internal Laravel.
- **`0001_01_01_000002_create_jobs_table.php`**: Membuat tabel queue/job background.
- **`2026_12_07_071126_create_kategoris_table.php`**: Membuat tabel `kategori`.
- **`2026_12_07_071256_create_lokasis_table.php`**: Membuat tabel `lokasi`.
- **`2026_12_07_071305_create_inventaris_table.php`**: Membuat tabel `inventaris` dengan kolom rincian kondisi (`qty_baik`, `qty_kurang_baik`, `qty_rusak`) dan `total_quantity` (storedAs).
- **`2026_12_15_064943_create_permission_tables.php`**: Membuat tabel Spatie Permission (`roles`, `permissions`, dll.).
- **`2026_12_15_103030_create_peminjamen_table.php`**: Membuat tabel dasar `peminjaman`.
- **`2026_12_18_034038_update_status_enum_on_peminjaman_table.php`**: Memperbarui ENUM `status` peminjaman (`sedang_dipinjam`, `sebagian_dikembalikan`, `sudah_balik`) dengan kompatibilitas SQLite & MySQL.
- **`2026_12_20_074849_add_return_fields_to_peminjaman_table.php`**: Menambahkan kolom pelacakan pengembalian (`tanggal_dikembalikan`, `diterima_oleh`, `catatan_pengembalian`).
- **`2026_12_21_043846_create_inventaris_fotos_table.php`**: Membuat tabel `inventaris_fotos`.
- **`2026_12_21_050424_create_peminjaman_details_table.php`**: Membuat tabel `peminjaman_details` untuk mendukung peminjaman multi-alat.
- **`2026_12_21_062416_create_peminjaman_returns_table.php`**: Membuat tabel event log `peminjaman_returns` untuk pencatatan pengembalian sebagian.
- **`2026_12_21_062534_add_jumlah_dikembalikan_to_peminjaman_details_table.php`**: Menambahkan kolom `jumlah_dikembalikan` ke `peminjaman_details`.
- **`2026_12_22_070000_create_surat_bebas_lab_table.php`**: Membuat tabel `surat_bebas_lab`.

### E. Direktori `database/seeders/` (Seeders)
- **`DatabaseSeeder.php`**: Seeder utama yang memanggil `RolePermissionSeeder` dan membuat akun demo bawaan untuk `admin`, `teknisi`, dan `staff`.
- **`RolePermissionSeeder.php`**: Mendefinisikan seluruh *permissions* sistem dan *roles* (`admin`, `teknisi`, `staff`) serta melakukan sinkronisasi hak akses secara idempoten.

### F. Direktori `routes/` (Routing)
- **`web.php`**: Mendaftarkan seluruh rute web aplikasi, termasuk rute tamu (login), rute autentikasi (dashboard, resource inventaris, kategori, lokasi, peminjaman multi-alat, pengembalian sebagian, dan surat bebas lab BL-11).

### G. Direktori `resources/views/` (Blade Templates)
- **`layouts/app.blade.php`**: Template kerangka utama (navbar berbasis RBAC, container flash message untuk `success` & `warning`, script Bootstrap 5).
- **`auth/login.blade.php`**: Halaman form login pengguna.
- **`inventaris/`**: Kumpulan view untuk indeks, tambah (`create`), edit (`edit`), dan rincian detail (`show` dengan galeri foto).
- **`kategori/`**: View daftar dan form kategori.
- **`lokasi/`**: View daftar dan form lokasi laboratorium.
- **`peminjaman/`**: View daftar peminjaman (`index`), form pengajuan multi-alat (`create`), dan form proses pengembalian sebagian (`kembalikan` dengan riwayat event log).
- **`surat_bebas_lab/`**: View daftar surat (`index`), form pembuatan surat (`create`), dan format preview/cetak surat resmi (`cetak`).

---
*Gunakan cheatsheet ini untuk memahami hubungan antar komponen secara utuh dalam menghadapi ujian!*
