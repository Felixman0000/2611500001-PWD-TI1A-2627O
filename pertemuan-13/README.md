# P13 - Pemilihan Data dan Formulir Edit

Pertemuan 13 melanjutkan P12 dengan menambahkan alur pemilihan satu data kontak dan menampilkan datanya pada formulir edit. P13 belum menyimpan perubahan; proses `UPDATE` dibahas pada P14. Fitur tambah kontak dan daftar kontak dari P12 tetap tersedia.

## Identitas

- Nama: Felix Sebastian
- NIM: `2611500001`
- Basis data: `db_pwd_2611500001`
- Tabel: `tbl_kontak_2611500001`

## Alur P13

1. Daftar kontak menampilkan tautan **Edit** dengan `id` data pada parameter GET.
2. Halaman memvalidasi `id` sebagai bilangan bulat positif. ID yang tidak valid dan data yang tidak ditemukan menampilkan pesan yang sesuai.
3. Untuk ID valid, halaman mengambil satu baris menggunakan prepared statement `SELECT ... WHERE id = ?`.
4. Nilai baris terpilih mengisi kembali nama, email, semester, tanggal, jenis pesan, topik minat, program studi, dan pesan. Nilai yang ditampilkan pada HTML di-escape dengan `bersihkan()`.
5. Tombol simpan pada mode edit dinonaktifkan. Jika permintaan edit dikirim, data tidak dimasukkan sebagai kontak baru; penyimpanan perubahan menunggu materi P14.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Impor `db_pwd_2611500001.sql` ke MySQL/phpMyAdmin. Berkas SQL menyiapkan basis data `db_pwd_2611500001` dan tabel `tbl_kontak_2611500001`.
3. Pastikan konfigurasi pada `koneksi.php` cocok dengan kredensial MySQL lokal.
4. Buka `http://2611500001-pwd-ti1a-2627o.test/pertemuan-13/index.php`.
5. Kirim formulir kontak untuk menguji fitur tambah, lalu gunakan tautan **Edit** pada kartu atau tabel Data Kontak.

## Pengujian

### D.3 Pengujian Tautan Edit dan Pengiriman Primary Key

| ID record | Tautan Edit | Parameter ID pada URL | Hasil |
| --- | --- | --- | --- |
| 4 | Dipilih dari kartu dan tabel | `id=4` | Sesuai |
| 7 (record uji sementara) | Dipilih dari kartu dan tabel | `id=7` | Sesuai; record uji dihapus setelah pengujian |

Contoh URL yang diperiksa:

- Record ID 4: `index.php?id=4#contact`
- Record ID 7: `index.php?id=7#contact`

**Catatan hasil:** Kedua tampilan READ menghasilkan tautan dengan primary key masing-masing dan fragment `#contact`. Tautan record ID 7 dipilih; formulir edit memuat data dengan ID tersebut. Tidak ada kendala.

**Status pengujian:** Berhasil.

### Checklist alur

- Muat halaman dan pastikan setiap kartu dan baris tabel data kontak memiliki tautan **Edit**. Tautan harus mengarah ke `index.php?id=<id>#contact`.
- Pilih sebuah data. Pastikan setiap field formulir terisi dari baris dengan ID tersebut, termasuk radio, checkbox, select, dan textarea.
- Uji ID berikut pada URL halaman:
  - `?id=abc`, `?id=0`, atau `?id[]=1`: tampilkan pesan ID tidak valid.
  - ID positif yang tidak ada, misalnya `?id=999999`: tampilkan pesan bahwa data tidak ditemukan.
- Pada mode edit, pastikan tombol **Simpan perubahan (materi P14)** dinonaktifkan dan data tetap tidak berubah. Jumlah baris pada tabel juga tidak boleh bertambah setelah permintaan formulir edit.
- Kirim formulir kontak dalam mode biasa. Pastikan validasi, pesan hasil, penyimpanan kontak baru, dan daftar kontak P12 tetap berjalan.
- Pastikan data yang berisi karakter HTML ditampilkan sebagai teks dan tidak dieksekusi sebagai markup.
