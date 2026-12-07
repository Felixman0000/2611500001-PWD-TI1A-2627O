# P11 - Koneksi PHP dan MySQL

Pertemuan 11 menggunakan artefak P10 sebagai baseline tanpa mengubah berkas pada direktori `pertemuan-10`. Salinan proyek dikembangkan pada `pertemuan-11` untuk membaca data kontak dari MySQL menggunakan ekstensi MySQLi.

## Identitas

- Nama: Felix Sebastian
- NIM: `2611500001`
- Basis data: `db_pwd_2611500001`
- Tabel: `tbl_kontak_2611500001`

## Implementasi

1. `koneksi.php` menyimpan konfigurasi dan membuka koneksi MySQLi ke basis data `db_pwd_2611500001`.
2. `index.php` menjalankan perintah `SELECT id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan FROM tbl_kontak_2611500001 ORDER BY id ASC`.
3. Setiap baris hasil kueri diproses dengan `mysqli_fetch_assoc()` dan disimpan ke larik `$daftarKontak`.
4. Larik ditampilkan pada halaman web melalui perulangan `foreach` dalam bagian **Daftar Kontak dari Basis Data**.
5. Semua nilai data yang dicetak ke HTML dilewatkan fungsi `bersihkan()`, yang menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
6. Halaman menampilkan pesan khusus jika tabel tidak memiliki data, serta pesan kesalahan jika kueri basis data gagal.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Impor `db_pwd_2611500001.sql` ke phpMyAdmin atau MySQL.
3. Pastikan tabel `tbl_kontak_2611500001` berisi sedikitnya satu baris untuk melihat hasil utama.
4. Buka proyek melalui URL Laragon, misalnya `http://2611500001-pwd-ti1a-2627o.test/pertemuan-11/index.php`.

## Pengujian

- Pastikan halaman dapat terhubung ke MySQL dan daftar kontak tampil.
- Pastikan nama, email, semester, tanggal, jenis pesan, minat, prodi, dan pesan berasal dari basis data.
- Uji pengamanan keluaran dengan memasukkan teks HTML pada salah satu nilai tabel, lalu pastikan teks ditampilkan sebagai teks, bukan dieksekusi.
- Uji kondisi kosong dengan mengosongkan tabel dan muat ulang halaman; pesan `Belum ada data kontak yang tersedia.` harus muncul.
- Uji kondisi kueri gagal melalui logika basis data dan pastikan pesan kesalahan dapat ditangani tanpa menampilkan aplikasi terputus secara tidak terkendali.
