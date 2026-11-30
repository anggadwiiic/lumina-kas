# LUMINA - Sistem Informasi Akuntansi dan Arus Kas UMKM

Aplikasi ini merupakan sistem akuntansi dan manajemen keuangan UMKM yang dibangun menggunakan CodeIgniter 3, PHP 8.1+, dan MySQL. Aplikasi ini dirancang untuk mencatat transaksi operasional, membentuk jurnal umum otomatis, memantau stok perlengkapan, aset tetap, piutang/utang, serta menghasilkan laporan keuangan. Terdapat dua peran akses: **Admin (Owner)** dan **Karyawan**.

## Fitur

1. **Beranda (Home)**: Pemilih periode laporan, status keseimbangan neraca, ringkasan metrik keuangan, dan peringatan jatuh tempo faktur.
2. **Input Transaksi**: Pencatatan transaksi harian dengan pembentukan jurnal otomatis dan pembatalan transaksi.
3. **Jurnal Umum, Kas & Bank, Piutang & Utang**: Pemantauan jurnal, mutasi saldo kas/rekening bank, dan tagihan beserta peringatan jatuh tempo.
4. **Perlengkapan & Aset Tetap**: Pemantauan stok rata-rata bergerak perlengkapan serta jadwal penyusutan aset tetap metode garis lurus.
5. **Master Data**: Pengelolaan **Kode Akun**, **Kode Bantu** (pelanggan/pemasok), dan **Saldo Awal** akun maupun pihak.
6. **Laporan Keuangan**: **Buku Besar**, **Buku Besar Pembantu**, **Neraca Saldo**, **Neraca Lajur**, **Laba Rugi**, **Neraca**, **Analisis Proyek**, serta **Anggaran & Realisasi**.
7. **Kontrol & Audit, Pengaturan, dan Manajemen User**: Konfigurasi kebijakan akuntansi perusahaan, pengelolaan pengguna (aktif/nonaktif akun), dan pembatasan hak akses berbasis peran (RBAC).

## Cara Penggunaan

1. **Masuk ke Sistem**: Login menggunakan username atau email yang sudah terdaftar.
2. **Atur Kebijakan Awal**: Buka menu **Pengaturan** (khusus Admin/Owner) untuk menyesuaikan nama perusahaan, tanggal awal pembukuan, batas kapitalisasi aset, peringatan tempo (hari), stok minimum default, dan umur aset.
3. **Siapkan Data Master (Bila Perlu)**: Lengkapi **Kode Akun**, **Kode Bantu**, dan item **Perlengkapan**. Jika melanjutkan pembukuan lama, isi **Saldo Awal**; jika mulai dari nol, langsung catat transaksi.
4. **Catat Transaksi Harian**: Buka **Input Transaksi**, klik **Tambah Transaksi**, lalu pilih jenis transaksi, akun kas/bank, dan nominal. Jurnal umum, saldo kas/bank, stok perlengkapan, dan faktur piutang/utang akan diperbarui otomatis.
5. **Pantau Laporan**: Periksa kondisi usaha melalui **Beranda**, **Neraca**, **Laba Rugi**, **Buku Besar**, dan **Kontrol & Audit** sesuai periode aktif.

## Screenshot

### 1. Halaman Login
![Halaman Login](screenshot/01-login.png)

### 2. Beranda (Home)
![Beranda](screenshot/02-dashboard.png)

### 3. Input Transaksi
![Input Transaksi](screenshot/03-input-transaksi.png)

### 4. Perlengkapan
![Perlengkapan](screenshot/04-perlengkapan.png)

### 5. Laporan Neraca
![Laporan Neraca](screenshot/05-laporan-neraca.png)

### 6. Manajemen User
![Manajemen User](screenshot/06-manajemen-user.png)

### 7. Pengaturan Sistem
![Pengaturan Sistem](screenshot/07-pengaturan.png)

## Role Akses

1. **Admin (Owner)**: Akses penuh seluruh modul operasional, master data, laporan keuangan, kontrol & audit, pengaturan sistem, dan manajemen user.
2. **Karyawan**: Akses operasional harian (Beranda, Input Transaksi, Kas & Bank, Piutang & Utang, Perlengkapan, Aset Tetap, dan Kode Bantu) sesuai hak akses RBAC.

## Instalasi

1. Clone repositori ini ke direktori web server lokal (ex: `C:\laragon\www\bukuzilla`).
2. Buat database MySQL bernama `lumina_tes`, lalu impor struktur dan data awal database.
3. Sesuaikan konfigurasi koneksi database pada file `application/config/database.php`.
4. Akses aplikasi melalui browser (ex: `http://bukuzilla.test` atau `http://localhost/bukuzilla`).
