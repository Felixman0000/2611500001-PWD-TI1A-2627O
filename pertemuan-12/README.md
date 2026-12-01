# P12 - Pengolahan Data Formulir dan Validasi PHP

Pertemuan 12 mengembangkan proyek web dengan menambahkan pengolahan formulir, validasi data di sisi server, serta penyimpanan dan pembacaan data kontak menggunakan MySQLi.

## Identitas
- Nama: Felix Sebastian
- NIM: `2611500001`
- Basis data: `db_pwd_nim`
- Tabel: `tbl_kontak_nim`

## Implementasi
1. `koneksi.php` mengatur koneksi PHP ke MySQL menggunakan MySQLi.
2. `fungsi.php` menyediakan fungsi `bersihkan()` untuk mengamankan keluaran HTML dan `panjangTeks()` untuk menghitung panjang teks UTF-8.
3. `index.php` mengambil data dari `tbl_kontak_nim` menggunakan `SELECT` dengan urutan `id ASC`.
4. Setiap baris hasil query diproses menggunakan `mysqli_fetch_assoc()` dan disimpan ke array `$dataKontak`.
5. Formulir menerima nama, email, semester, tanggal kunjungan, jenis pesan, topik yang diminati, program studi, dan pesan.
6. PHP memvalidasi nama (3–50 karakter), email, semester (1–14), tanggal, jenis pesan, topik, program studi, dan pesan (maksimal 300 karakter).
7. Pilihan topik digabungkan menggunakan `implode()` sebelum disimpan ke basis data.
8. Data disimpan menggunakan prepared statement melalui `mysqli_prepare()`, `mysqli_stmt_bind_param()`, dan `mysqli_stmt_execute()`.
9. Pesan kesalahan, status, dan input sebelumnya disimpan sementara menggunakan `$_SESSION`, kemudian halaman diarahkan kembali ke `index.php#contact`.
10. Data kontak ditampilkan menggunakan `foreach` pada bagian **Data Kontak dari Basis Data**.
11. Keluaran data kontak diamankan menggunakan `bersihkan()` sebelum ditampilkan ke halaman.
12. `script.js` mengatur navigasi responsif dan validasi formulir di sisi browser.

## Menjalankan
1. Ekstrak folder proyek ke direktori web server Laragon/XAMPP.
2. Jalankan Apache dan MySQL.
3. Impor `db_pwd_2611500001.sql` melalui phpMyAdmin. File SQL membuat basis data `db_pwd_nim`, tabel `tbl_kontak_nim`, dan empat data contoh.
4. Periksa konfigurasi pada `koneksi.php`. Pengaturan bawaan menggunakan host `localhost`, pengguna `root`, dan password kosong. Sesuaikan jika konfigurasi MySQL berbeda.
5. Buka proyek melalui alamat lokal, misalnya `http://localhost/pertemuan-12/index.php`.

## Pengujian

### Hasil pengujian yang telah dilakukan
- **Lulus** — Pemeriksaan sintaks `index.php`, `fungsi.php`, dan `koneksi.php` menggunakan `php -l`; ketiganya tidak menemukan kesalahan sintaks.
- **Lulus** — Pemeriksaan sintaks `script.js` menggunakan `node --check`.
- **Lulus** — Empat pengujian fungsi PHP: `bersihkan()` untuk teks HTML dan nilai `null`, `panjangTeks()` untuk teks, serta `tebal()` untuk keluaran yang telah diamankan.
- **Lulus** — Pemeriksaan struktur kode memastikan query `SELECT` menggunakan kolom kontak yang diperlukan dan mengurutkan data berdasarkan `id ASC`.
- **Lulus** — Pemeriksaan struktur kode memastikan proses `INSERT` menggunakan prepared statement dan parameter binding.
- **Lulus** — Pemeriksaan keberadaan aturan validasi sisi server, penggunaan `bersihkan()` pada data yang ditampilkan, serta pencegahan submit formulir sebelum validasi JavaScript selesai.
- **Lulus** — Pemeriksaan file SQL memastikan basis data dan tabel yang dikonfigurasi dibuat, serta empat data contoh disediakan.
- **Lulus** — Pemeriksaan referensi `style.css`, `script.js`, dan mekanisme cadangan jika foto profil belum tersedia.

### Pengujian lanjutan di Laragon/XAMPP
Pengujian langsung melalui browser dan MySQL belum dapat dilakukan di lingkungan pemeriksaan ini karena ekstensi PHP MySQLi dan server MySQL tidak tersedia. Lanjutkan pengujian berikut di komputer lokal:
1. Pastikan halaman dapat dibuka setelah Apache dan MySQL dijalankan serta file SQL diimpor.
2. Pastikan empat data contoh tampil pada bagian **Data Kontak dari Basis Data**.
3. Kirim formulir dengan data valid, lalu pastikan data baru tersimpan dan muncul pada daftar setelah halaman dimuat ulang.
4. Coba kirim formulir dengan data tidak valid atau belum lengkap, lalu pastikan pesan validasi ditampilkan dan data tidak disimpan.
5. Kosongkan tabel untuk memastikan pesan `Belum ada data kontak yang tersimpan.` ditampilkan.
6. Jika ingin menampilkan foto profil, letakkan berkas bernama `foto-profil.jpg` di dalam folder `img`.

Validasi JavaScript membantu pengguna saat mengisi formulir, sedangkan validasi PHP tetap menjadi pemeriksaan utama sebelum data disimpan.
