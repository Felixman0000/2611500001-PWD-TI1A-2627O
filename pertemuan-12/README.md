# P12 - Pengolahan Data Formulir dan Validasi PHP

Pertemuan 12 mengembangkan proyek web dengan menambahkan pengolahan formulir, validasi data di sisi server, serta penyimpanan dan pembacaan data kontak menggunakan MySQLi.

## Identitas
- Nama: Felix Sebastian
- NIM: `2611500001`
- DBMS: MySQL
- Host: `localhost`
- Port: `3306`
- Pengguna bawaan Laragon: `root`
- Password bawaan: kosong
- Basis data: `db_pwd_2611500001`
- Tabel: `tbl_kontak_2611500001`

## Implementasi
1. `koneksi.php` mengatur koneksi PHP ke MySQL menggunakan MySQLi, host, pengguna, password, nama basis data, dan port.
2. `fungsi.php` menyediakan fungsi `bersihkan()` untuk mengamankan keluaran HTML dan `panjangTeks()` untuk menghitung panjang teks UTF-8.
3. `index.php` mengambil data dari `tbl_kontak_2611500001` menggunakan `SELECT` dengan urutan `id ASC`.
4. Setiap baris hasil query diproses menggunakan `mysqli_fetch_assoc()` dan disimpan ke array `$dataKontak`.
5. Formulir menerima nama, email, semester, tanggal kunjungan, jenis pesan, topik yang diminati, program studi, dan pesan.
6. PHP memvalidasi nama (3–50 karakter), email, semester (1–14), tanggal, jenis pesan, topik, program studi, dan pesan (maksimal 300 karakter).
7. Pilihan topik digabungkan menggunakan `implode()` sebelum disimpan ke basis data.
8. Data disimpan menggunakan prepared statement melalui `mysqli_prepare()`, `mysqli_stmt_bind_param()`, dan `mysqli_stmt_execute()`.
9. Pesan kesalahan, status, dan input sebelumnya disimpan sementara menggunakan `$_SESSION`, kemudian halaman diarahkan kembali ke `index.php#contact`.
10. Data kontak ditampilkan menggunakan `foreach` pada bagian **Data Kontak dari Basis Data**.
11. Keluaran data kontak diamankan menggunakan `bersihkan()` sebelum ditampilkan ke halaman.
12. `script.js` mengatur navigasi responsif dan validasi formulir di sisi browser.

## Menjalankan di Laragon
1. Ekstrak ZIP proyek ke direktori web server, misalnya `C:\laragon\www\PWD\...\pertemuan-12`.
2. Jalankan Apache dan MySQL dari Laragon.
3. Pastikan MySQL berjalan pada port `3306`. Konfigurasi bawaan `koneksi.php` memakai host `localhost`, pengguna `root`, password kosong, dan port `3306`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Pilih menu **Import**, lalu pilih file `db_pwd_2611500001.sql` dari folder proyek.
6. Jalankan import. File SQL akan membuat database `db_pwd_2611500001` jika belum ada, memilih database tersebut, membuat tabel `tbl_kontak_2611500001`, dan memasukkan dua data contoh.
7. Pastikan database dan tabel tersebut muncul di phpMyAdmin.
8. Buka proyek melalui alamat lokal, misalnya `http://localhost/PWD/2627/0/tila/2611500001-PWD-TIIA-26270/pertemuan-12/index.php`.

**Penting:**
- File SQL disiapkan untuk MySQL 8.x. Dump sumber menyatakan dibuat dari MySQL 8.4.3 dan memakai collation `utf8mb4_0900_ai_ci`, yang didukung MySQL 8.
- Jangan mengimpor file SQL berulang kali ke database yang sama jika tabel sudah terbentuk, karena perintah `CREATE TABLE` dan data contoh dapat berbenturan dengan tabel/data yang sudah ada.
- Jika MySQL Laragon memakai port atau kredensial berbeda, sesuaikan variabel `$host`, `$user`, `$password`, dan `$port` di `koneksi.php`.
- Nama database dan tabel harus sama persis dengan konfigurasi di `koneksi.php`, query di `index.php`, serta struktur pada file SQL.

## Pengujian

### Pemeriksaan statis pada paket revisi
- Sintaks PHP pada `index.php`, `koneksi.php`, dan `fungsi.php` diperiksa menggunakan `php -l`.
- Sintaks JavaScript pada `script.js` diperiksa menggunakan `node --check`.
- Nama database dan tabel pada koneksi, query PHP, SQL, dan dokumentasi diperiksa konsistensinya.
- Kesesuaian jumlah kolom INSERT dengan parameter prepared statement diperiksa.

### Pengujian yang perlu dilakukan di komputer lokal
1. Pastikan halaman dapat dibuka setelah Apache dan MySQL dijalankan serta file SQL diimpor.
2. Pastikan dua data contoh tampil pada bagian **Data Kontak dari Basis Data**.
3. Kirim formulir dengan data valid, lalu pastikan data baru tersimpan dan muncul pada daftar setelah halaman dimuat ulang.
4. Coba kirim formulir dengan data tidak valid atau belum lengkap, lalu pastikan pesan validasi ditampilkan dan data tidak disimpan.
5. Jika ingin menguji kondisi tabel kosong, buat cadangan data terlebih dahulu sebelum mengosongkan tabel.
6. Jika ingin menampilkan foto profil, letakkan berkas bernama `foto-profil.jpg` di dalam folder `img`.

Validasi JavaScript membantu pengguna saat mengisi formulir, sedangkan validasi PHP tetap menjadi pemeriksaan utama sebelum data disimpan.
