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

### Pengujian Tautan Edit dan Pengiriman Primary Key

| ID record | Tautan Edit | Parameter ID pada URL | Hasil |
| --- | --- | --- | --- |
| 4 | Dipilih dari kartu dan tabel | `id=4` | Sesuai |
| 7 (record uji sementara) | Dipilih dari kartu dan tabel | `id=7` | Sesuai; record uji dihapus setelah pengujian |

Contoh URL yang diperiksa:

- Record ID 4: `index.php?id=4#contact`
- Record ID 7: `index.php?id=7#contact`

**Catatan hasil:** Kedua tampilan READ menghasilkan tautan dengan primary key masing-masing dan fragment `#contact`. Tautan record ID 7 dipilih; formulir edit memuat data dengan ID tersebut. Tidak ada kendala.

**Status pengujian:** Berhasil.

### Pengujian Penerimaan dan Validasi Primary Key melalui GET

| Parameter ID | Kondisi yang diuji | Hasil aktual |
| --- | --- | --- |
| `4` | Bilangan bulat positif | Lolos validasi; tidak menampilkan pesan `ID data tidak valid.` |
| `abc` | Bukan bilangan bulat | Ditolak; menampilkan `ID data tidak valid.` |
| `0` | Di bawah batas minimal 1 | Ditolak; menampilkan `ID data tidak valid.` |
| `id[]=1` | Nilai berbentuk array, bukan teks | Ditolak; menampilkan `ID data tidak valid.` |
| `  4  ` | Bilangan bulat dengan spasi di sekelilingnya | Spasi dipangkas; lolos validasi |

URL yang diuji:

- ID valid: `index.php?id=4#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil:** Parameter diterima melalui GET, nilai array ditolak, spasi di awal/akhir input dipangkas, lalu `FILTER_VALIDATE_INT` dengan `min_range` 1 membedakan ID valid dan tidak valid. Pesan kesalahan ditampilkan sesudah formulir. Tidak ada kendala.

**Status pengujian:** Berhasil.

### Pengujian Pengambilan Record dengan MySQLi Prepared Statement

Kueri yang digunakan pada tabel proyek:

```sql
SELECT * FROM tbl_kontak_2611500001 WHERE id = ?
```

Alur kueri menggunakan `mysqli_prepare()`, `mysqli_stmt_bind_param()` dengan tipe `i`, `mysqli_stmt_execute()`, `mysqli_stmt_get_result()`, dan `mysqli_fetch_assoc()`. Hasil dilepas dengan `mysqli_free_result()` dan statement ditutup dengan `mysqli_stmt_close()`. Lingkungan PHP harus menyediakan MySQLi dengan dukungan `mysqli_stmt_get_result()`.

| Kondisi | Pesan aplikasi |
| --- | --- |
| Persiapan statement gagal | `Kueri pengambilan data gagal disiapkan.` |
| Pengikatan atau eksekusi gagal | `Kueri pengambilan data gagal dijalankan.` |
| Hasil kueri gagal dibaca | `Hasil pengambilan data gagal dibaca.` |
| Record tidak ditemukan | `Data dengan ID tersebut tidak ditemukan.` |
| Record ditemukan | `Data berhasil ditemukan.` |

| ID yang diuji | Kondisi record | Hasil aktual | Hasil |
| --- | --- | --- | --- |
| `4` | Tersedia | `Data berhasil ditemukan.` | Sesuai |
| `999999` | Tidak tersedia | `Data dengan ID tersebut tidak ditemukan.` | Sesuai |

**Catatan hasil:** ID valid mengambil record menggunakan parameter prepared statement. ID positif yang tidak ada ditangani sebagai record tidak ditemukan. Kedua pesan tampil sesudah formulir. Tidak ada kendala.

**Status pengujian:** Berhasil.

### Checklist alur

- Muat halaman dan pastikan setiap kartu dan baris tabel data kontak memiliki tautan **Edit**. Tautan harus mengarah ke `index.php?id=<id>#contact`.
- Pilih sebuah data. Pastikan setiap field formulir terisi dari baris dengan ID tersebut, termasuk radio, checkbox, select, dan textarea.
- Uji ID berikut pada URL halaman:
  - `?id=abc`, `?id=0`, atau `?id[]=1`: tampilkan pesan `ID data tidak valid.`.
  - ID positif yang tidak ada, misalnya `?id=999999`: tampilkan `Data dengan ID tersebut tidak ditemukan.`.
- Pada mode edit, pastikan tombol **Simpan perubahan (materi P14)** dinonaktifkan dan data tetap tidak berubah. Jumlah baris pada tabel juga tidak boleh bertambah setelah permintaan formulir edit.
- Kirim formulir kontak dalam mode biasa. Pastikan validasi, pesan hasil, penyimpanan kontak baru, dan daftar kontak P12 tetap berjalan.
- Pastikan data yang berisi karakter HTML ditampilkan sebagai teks dan tidak dieksekusi sebagai markup.
