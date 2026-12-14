# P14 - CRUD UPDATE II

Pertemuan 14 melanjutkan P13 dengan mengaktifkan penyimpanan perubahan pada formulir edit menggunakan operasi `UPDATE`. Praktik ini mempertahankan fungsi tambah dan daftar kontak P13, lalu menambahkan pemrosesan POST, validasi data, pemeriksaan record, prepared statement, flash message, dan pola PRG (Post/Redirect/Get).

Direktori P14 merupakan pengembangan terpisah dari P13. Artefak P13 tetap dijaga sebagai baseline dan tidak perlu dimodifikasi untuk menyelesaikan modul P14.

## Identitas

- Nama: Felix Sebastian
- NIM: `2611500001`
- Kelompok: TI1A
- Mata kuliah: Pemrograman Web Dasar
- Tahun ajaran: 2026/2027 Gasal
- Modul acuan: `Modul P14 - PWD OBE 2026.2027.Gasal - v2.0 by Yohanes Setiawan Japriadi.pdf`
- Basis data P14: `db_pwd_2611500001`
- Nama tabel: `tbl_kontak_2611500001`
- Berkas utama: `index.php`
- Berkas ekspor SQL akhir: `db_pwd_nim.sql`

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

## Ringkasan Modul P14

Tahapan modul P14 dibagi menjadi Poin A sampai K:

- **Poin A:** Mendokumentasikan identitas pengembangan dan ruang lingkup P14.
- **Poin B:** Memastikan baseline P13, menyalin proyek ke P14, dan memeriksa lingkungan Laragon serta basis data.
- **Poin C:** Mendokumentasikan alur pemahaman proses CREATE, READ, dan UPDATE.
- **Poin D:** Mengaktifkan pemrosesan POST, aksi tersembunyi, dan pemisahan tombol tambah/edit.
- **Poin E:** Memeriksa metode permintaan, nilai aksi, dan primary key.
- **Poin F:** Menormalisasi serta memvalidasi data POST beserta old input.
- **Poin G:** Mengecek keberadaan record dan menjalankan UPDATE dengan prepared statement.
- **Poin H:** Menerapkan PRG dan flash message.
- **Poin I:** Mempertahankan nilai formulir serta menangani primary key dan record yang tidak valid.
- **Poin J:** Menyempurnakan mode formulir dan memverifikasi nilai terbaru melalui READ.
- **Poin K:** Melengkapi database SQL, README, dan pengujian akhir.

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

| Poin | Status | Ringkasan |
| --- | --- | --- |
| A | Selesai | Identitas pengembangan, tujuan, ruang lingkup, dan ringkasan modul P14 didokumentasikan. |
| B-K | Belum dikerjakan pada tahap ini | Dilanjutkan setelah Poin A di-commit dan di-push secara manual oleh pengguna. |

## Hasil Pengujian

Belum ada hasil pengujian P14 yang dapat dicatat pada tahap ini. Pengujian akan ditambahkan mulai Poin B dan diperbarui pada Poin-poin implementasi berikutnya, dengan bukti berdasarkan Apache/Laragon, phpMyAdmin, dan browser.

## Menjalankan

Menjalankan P14 akan diperbarui setelah proyek dan konfigurasi P14 diselesaikan pada Poin berikutnya. Environment yang digunakan adalah Laragon pada Windows dengan Apache, MySQL, PHP, dan MySQLi.
