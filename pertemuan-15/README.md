# PWD - Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)

## Identitas Pengembangan

- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 15
- Topik: CRUD - DELETE melalui POST dan Persiapan UAS
- Direktori pengembangan: `pertemuan-15/`
- Baseline: kode final P14

## Ruang Lingkup P15

Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel `tbl_kontak_2611500001` serta mengintegrasikan operasi CRUD.

Ruang lingkup pengembangan meliputi:

1. Penambahan formulir DELETE pada halaman READ.
2. Pengiriman permintaan penghapusan menggunakan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi primary key.
4. Eksekusi DELETE menggunakan MySQLi Prepared Statement dengan kondisi WHERE berdasarkan primary key.
5. Penerapan PRG dan flash message berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan.

## Catatan Tahapan Pengembangan

### Tahap A - Pendahuluan

- Posisi P15: melanjutkan aplikasi P14 dengan menambahkan operasi DELETE dan mengintegrasikan CRUD.
- Fokus pengembangan: penghapusan data melalui POST dan integrasi CRUD pada satu tabel.
- Status: ruang lingkup pengembangan telah dipahami.
- Perubahan kode: belum dilakukan pada tahap ini.

### Tahap C - Memahami Konsep dan Alur Operasi DELETE

- Operasi: DELETE berdasarkan primary key (`id`).
- Metode pengiriman: POST setelah konfirmasi pengguna.
- Pemrosesan: validasi primary key dan MySQLi Prepared Statement.
- Penanganan hasil: PRG dan flash message berbasis session.
- Tujuan penghapusan: satu record pada tabel `tbl_kontak_2611500001`.
- Perubahan kode: belum dilakukan pada tahap ini.
- Status: alur operasi DELETE telah dipahami.

### D.1 Menambahkan Aksi DELETE

- Berkas: `index.php`.
- Lokasi: pemeriksaan daftar aksi formulir POST.
- Aksi yang diizinkan: `tambah`, `update`, dan `hapus`.
- Status: selesai.

### D.2 Validasi Primary Key DELETE

- Berkas: `index.php`.
- Variabel: `$idInput` dan `$idHapus`.
- Validasi: `FILTER_VALIDATE_INT` dengan minimum `1`.
- Status: kode validasi telah ditambahkan.
- Pengujian fungsional: dilakukan pada tahap G.

### E. Menjalankan Operasi DELETE

- Berkas: `index.php`.
- Kueri: `DELETE FROM tbl_kontak_2611500001 WHERE id = ?`.
- Pemrosesan: MySQLi Prepared Statement.
- Parameter: `$idHapus` dengan tipe integer.
- Pemeriksaan hasil: `mysqli_stmt_affected_rows()`.
- Penanganan hasil: pesan keberhasilan atau kesalahan melalui session.
- Penutupan statement: `mysqli_stmt_close()`.
- Pengujian fungsional: dilakukan pada tahap G.
- Status: kode DELETE telah ditambahkan.

### F. Menerapkan PRG dan Flash Message

- Pengalihan: `index.php#contact` setelah pemrosesan DELETE.
- Pola: Post-Redirect-Get (PRG).
- Pesan: keberhasilan dan kesalahan melalui session.
- Penampilan pesan: menggunakan mekanisme flash message P14.
- Pengujian fungsional: dilakukan pada tahap G.
- Status: pemeriksaan kode selesai.

### G. Menambahkan Formulir DELETE

- Berkas: `index.php` dan `style.css`.
- Formulir: POST dengan nilai `aksi` dan `id`.
- Konfirmasi: JavaScript `confirm()`.
- Tampilan: tombol Edit dan Delete pada setiap record.
- Pengujian pembatalan penghapusan: berhasil.
- Pengujian penghapusan dan pesan flash: berhasil.
- Pemeriksaan data setelah halaman dimuat ulang: berhasil.
- Status: selesai.

Hasil aktual:

- Pengujian pembatalan pada record ID `4` mempertahankan record.
- Pengujian penghapusan melalui browser berhasil menghapus record ID `3` dan menampilkan `Data berhasil dihapus`.
- Pengujian HTTP valid DELETE berhasil menghapus record uji ID `6`.
- Pengujian `id=abc` menghasilkan HTTP `302` dan pesan ID tidak valid.
- Pengujian `id=999999` menghasilkan HTTP `302` dan pesan record tidak ditemukan.
- Refresh berikutnya tidak menampilkan flash message DELETE kembali.

### H. Persiapan UAS

- Ruang lingkup: pengembangan aplikasi CRUD satu tabel.
- Materi: HTML, CSS, PHP, MySQLi, validasi, session, PRG, dan Git/GitHub.
- Durasi UAS: 100 menit.
- Lingkungan pengerjaan: Laragon dan localhost.
- Pengumpulan: repositori GitHub dan LMS.
- Status: persiapan teknis dan materi telah diperiksa.

## B.1 Pemeriksaan Artefak P14

- Direktori sumber: `pertemuan-14/`.
- Status aplikasi: dapat dijalankan.
- Fitur READ: data berhasil ditampilkan.
- Fitur CREATE: berhasil.
- Fitur UPDATE: berhasil.
- Fitur DELETE: belum tersedia pada baseline P14.
- Status pemeriksaan: berhasil.
- Catatan kendala: tidak ada.

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2611500001`.
- Nama tabel: `tbl_kontak_2611500001`.
- Atribut primary key: `id`.
- Tipe data `id`: `INT`.
- `AUTO_INCREMENT`: ya.
- Jumlah record saat pemeriksaan: 4.
- Record tersedia untuk pengujian: ID `1`, `2`, `4`, dan `5`.
- Basis data tersedia: ya.
- Tabel kontak tersedia: ya.
- Struktur atribut sesuai: ya.
- Primary key dan `AUTO_INCREMENT` sesuai: ya.
- Record kontak tersedia: ya.
- Status pemeriksaan: berhasil.
- Catatan kendala: tidak ada.

## Hasil Pengujian Akhir P15

- Sintaks PHP: `index.php`, `fungsi.php`, dan `koneksi.php` lolos `php -l`.
- Akses aplikasi: P15 merespons HTTP `200`.
- CREATE: berhasil menyimpan data baru dan menampilkan pesan sukses.
- READ: kartu dan tabel menampilkan data kontak.
- UPDATE: berhasil mengubah record uji dan menampilkan pesan sukses.
- DELETE: berhasil menghapus record uji melalui POST dan prepared statement.
- Pembatalan konfirmasi: record tetap tersedia.
- Validasi primary key: `id=abc` ditolak.
- Record tidak ditemukan: `id=999999` menghasilkan pesan kesalahan.
- PRG: permintaan POST mengarah ke GET `index.php#contact`.
- Flash message: pesan sukses tampil satu kali lalu dibersihkan.
- Basis data akhir: 4 record tersedia pada ID `1`, `2`, `4`, dan `5`.
- Ekspor: `db_pwd_2611500001.sql` memuat struktur tabel dan data akhir.

Hasil aktual:

- Aplikasi P14 merespons HTTP `200`.
- CREATE sementara berhasil menyimpan record uji.
- UPDATE sementara berhasil mengubah record uji.
- Record uji dibersihkan setelah pemeriksaan.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan

- Lokasi direktori proyek: `C:\laragon\www\2611500001-PWD-TI1A-2627O\pertemuan-15\`.
- `index.php`: tersedia.
- `fungsi.php`: tersedia.
- `koneksi.php`: tersedia.
- `script.js`: tersedia.
- `style.css`: tersedia.
- `README.md`: tersedia.
- Direktori `img/` dan `Foto-Profil.jpg`: tersedia.
- Apache: berjalan.
- MySQL: berjalan.
- Alamat aplikasi P15: `http://2611500001-pwd-ti1a-2627o.test/pertemuan-15/`.
- Halaman utama: dapat diakses.
- Tampilan profil dan navigasi: sesuai.
- Penyajian data kontak: berhasil.
- Status pemeriksaan: berhasil.
- Catatan kendala: tidak ada.
