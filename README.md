# Laporan PDF Daftar Siswa

Implementasi latihan laporan PDF menggunakan PHP, MySQL, dan FPDF. Aplikasi mengambil data siswa dari tabel `mahasiswa` lalu menghasilkan PDF berisi daftar siswa kelas IX jurusan Rekayasa Perangkat Lunak.

## Persyaratan

- PHP 8.1+ dengan ekstensi `mysqli`
- MySQL 8+ atau MariaDB
- Composer

## Menjalankan

1. Pasang dependensi: `composer install`.
2. Impor `database.sql` ke MySQL, misalnya: `mysql -u root -p < database.sql`.
3. Atur koneksi lewat environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS`. Nilai bawaan: `127.0.0.1`, `3306`, `tutorial`, `root`, dan password kosong.
4. Jalankan server dari folder proyek: `php -S localhost:8000`.
5. Buka `http://localhost:8000/laporan.php`. Browser akan menampilkan PDF; gunakan tombol unduh untuk menyimpan salinannya.

## Struktur

- `database.sql`: membuat database, tabel, dan data contoh.
- `koneksi.php`: koneksi MySQL dengan `mysqli` dan penanganan error.
- `laporan.php`: membuat laporan PDF menggunakan FPDF.

## Usulan dan deskripsi final project EAS

**Usulan: Sistem Informasi Perpustakaan Sekolah.** Aplikasi web untuk membantu petugas mengelola koleksi buku, anggota, peminjaman, pengembalian, dan keterlambatan.

**Deskripsi:** Sistem menyediakan autentikasi petugas, CRUD data buku dan anggota, pencatatan transaksi peminjaman/pengembalian, pencarian koleksi, serta laporan transaksi berdasarkan rentang tanggal. Data disimpan di MySQL, antarmuka dibuat dengan HTML, CSS, dan PHP, dan laporan dapat diunduh sebagai PDF. Fitur inti yang akan didemonstrasikan adalah alur peminjaman sampai pengembalian, validasi stok dan anggota, serta rekap laporan. Proyek ini ditujukan untuk mengurangi pencatatan manual dan memudahkan petugas melihat status koleksi.

Proposal ini adalah contoh dan dapat disesuaikan dengan minat serta ketentuan kelas.
