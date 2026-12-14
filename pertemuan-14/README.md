# P14 - CRUD UPDATE II

Pertemuan 14 melanjutkan P13 dengan mengaktifkan penyimpanan perubahan pada formulir edit menggunakan operasi `UPDATE`. Praktik ini mempertahankan fungsi tambah dan daftar kontak P13, lalu menambahkan pemrosesan POST, validasi data, pemeriksaan record, prepared statement, flash message, dan pola PRG (Post/Redirect/Get).

Direktori P14 merupakan pengembangan terpisah dari P13. Artefak P13 tetap dijaga sebagai baseline dan tidak perlu dimodifikasi untuk menyelesaikan modul P14.

## Tujuan P14

1. Menerima formulir melalui metode POST.
2. Membatasi aksi formulir hanya pada `tambah` atau `update`.
3. Memvalidasi primary key dan seluruh field pada sisi server.
4. Memeriksa bahwa record edit benar-benar tersedia.
5. Menjalankan `UPDATE` melalui MySQLi prepared statement.
6. Menggunakan session untuk pesan flash dan nilai formulir lama.
7. Menerapkan redirect setelah POST agar refresh tidak mengirim ulang perubahan.
8. Mempertahankan fungsi CREATE dan READ P13.
9. Mendokumentasikan hasil pengujian dan ekspor basis data P14.

## Alur Data P14

1. Mode tambah menerima data baru dan menyimpannya melalui operasi INSERT.
2. Daftar kontak mempertahankan tautan Edit yang berisi primary key `id`.
3. Mode edit memuat record berdasarkan `id` dengan prepared statement.
4. Pengiriman update hanya dijalankan untuk aksi `update`.
5. Data dinormalisasi, lalu divalidasi untuk nama, email, semester, tanggal, jenis pesan, minat, prodi, dan pesan.
6. Checkbox dibatasi pada nilai `HTML` dan `CSS`; nilai duplikat dihilangkan.
7. Nilai lama disimpan pada session ketika validasi gagal.
8. Record diperiksa terlebih dahulu sebelum operasi `UPDATE` dijalankan.
9. Hasil berhasil atau gagal disimpan sebagai flash message session.
10. Pola PRG mengarahkan kembali ke formulir dan fragment `#contact`.

## Struktur Utama

- `id`: integer, primary key, auto increment.
- `nama`: nama lengkap.
- `email`: alamat email.
- `semester`: bilangan 1 sampai 14.
- `tanggal`: tanggal kalender format `YYYY-MM-DD`.
- `jenis_pesan`: `pertanyaan` atau `saran`.
- `minat`: daftar topik, minimal satu dari `HTML` atau `CSS`.
- `prodi`: `SI` atau `TI`.
- `pesan`: teks wajib, maksimal 300 karakter.

## Status Poin

| Poin | Status                          | Ringkasan                                                                                         |
| ---- | ------------------------------- | ------------------------------------------------------------------------------------------------- |
| A    | Selesai                         | Identitas pengembangan, tujuan, ruang lingkup, dan ringkasan modul P14 didokumentasikan.          |
| B    | Selesai                         | Baseline P13, artefak P14, Laragon, Apache, MySQL, dan akses browser telah diverifikasi.           |
| C-K  | Belum dikerjakan pada tahap ini | Dilanjutkan setelah Poin B di-commit dan di-push secara manual oleh pengguna.                     |

## Verifikasi Poin B

- Direktori P13 tetap menjadi baseline dan tidak mengalami perubahan.
- File `index.php`, `koneksi.php`, `fungsi.php`, `script.js`, `style.css`, dan `db_pwd_2611500001.sql` pada P14 identik dengan versi P13 berdasarkan pembanding hash file.
- Aset `img/Foto-Profil.jpg` pada P14 identik dengan aset P13.
- Apache Laragon aktif dan aplikasi P14 merespons HTTP `200` pada `http://2611500001-pwd-ti1a-2627o.test/pertemuan-14/index.php`.
- Judul halaman yang diterima adalah `Profil Mahasiswa`.
- MySQL aktif dan basis data `db_pwd_2611500001` beserta tabel `tbl_kontak_2611500001` tersedia.
- Pemeriksaan awal menemukan satu record pada tabel kontak.
- Sintaks PHP P14 untuk `index.php`, `koneksi.php`, dan `fungsi.php` lolos pemeriksaan dengan PHP `8.1.10`.

## Hasil Pengujian

Poin B belum menguji operasi UPDATE karena implementasi P14 belum dimulai. Pengujian UPDATE, validasi, PRG, session, record tidak valid, dan hasil akhir akan ditambahkan pada Poin-poin berikutnya.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Pastikan basis data `db_pwd_2611500001` dan tabel `tbl_kontak_2611500001` tersedia.
3. Pastikan konfigurasi pada `koneksi.php` cocok dengan kredensial MySQL lokal.
4. Buka `http://2611500001-pwd-ti1a-2627o.test/pertemuan-14/index.php`.
