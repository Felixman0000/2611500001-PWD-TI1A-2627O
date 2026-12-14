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

| Poin | Status                          | Ringkasan                                                                                          |
| ---- | ------------------------------- | -------------------------------------------------------------------------------------------------- |
| A    | Selesai                         | Identitas pengembangan, tujuan, ruang lingkup, dan ringkasan modul P14 didokumentasikan.           |
| B    | Selesai                         | Baseline P13, artefak P14, Laragon, Apache, MySQL, dan akses browser telah diverifikasi.           |
| C    | Selesai                         | Pemahaman alur CREATE, READ, UPDATE, PRG, validasi, dan prepared statement didokumentasikan.       |
| D    | Selesai                         | Hidden aksi dan primary key, atribut validasi mode, serta pemisahan tombol tambah/edit diaktifkan. |
| E    | Selesai                         | Pemeriksaan metode POST, aksi formulir, dan primary key update diimplementasikan.                 |
| F    | Selesai                         | Normalisasi, duplikasi minat, validasi server, dan old input sesi diimplementasikan.             |
| G    | Selesai                         | Pemeriksaan record dan prepared statement UPDATE diimplementasikan beserta penanganan kesalahan. |
| H    | Selesai                         | PRG dan flash message diperlakukan sebagai pesan sekali tampil melalui session.                   |
| I    | Selesai                         | Old input edit dipertahankan dan primary key invalid/record tidak ditemukan dibedakan.             |
| J    | Selesai                         | Form tambah/edit dan tautan READ diverifikasi; nilai UPDATE terbaru tampil pada daftar.            |
| K    | Selesai                         | Pengujian akhir dirangkum dan database final diekspor ke `db_pwd_nim.sql`.                        |

## Verifikasi Poin H

- Setiap permintaan POST dialihkan menggunakan `header("Location: ...")`.
- Update berhasil dialihkan ke `index.php#contact`.
- Update gagal atau record tidak ditemukan dialihkan ke `index.php?id={id}#contact`.
- Flash message disimpan pada session sebagai `status_validasi`/`contact_form_status`.
- Daftar error disimpan sebagai `form_errors`/`contact_form_errors`.
- Nilai lama disimpan sebagai `old_input`/`contact_form_old`.
- Nilai session diambil satu kali saat GET dan segera dihapus.
- Refresh berikutnya tidak mengulang permintaan POST dan tidak menampilkan pesan lama.

### Hasil Aktual Pengujian Poin H

| Pengujian | HTTP/Redirect | Hasil |
| --- | --- | --- |
| UPDATE valid ID `4` | `302` ke `index.php#contact` | Data berubah dan redirect GET berhasil |
| Reload halaman setelah update | GET ulang | Tidak mengirim ulang POST; record tidak bertambah atau diubah lagi |
| Refresh kedua halaman | GET ulang | Flash success tidak tampil kembali |

## Verifikasi Poin I

- Validasi update yang gagal menyimpan nilai formulir lama beserta `contact_id`.
- Pada GET edit, old input hanya digunakan jika primary key-nya sama dengan record yang diminta.
- Nilai awal database tetap digunakan jika tidak ada old input yang cocok.
- Primary key update yang tidak valid menyimpan penanda blokir session; setelah redirect formulir tidak ditampilkan.
- Record tidak ditemukan menampilkan pesan khusus dan tidak menampilkan formulir/tombol simpan.
- Nilai minat yang dikirim ulang dipakai untuk memulihkan checkbox, bukan nilai lama dari database.

### Hasil Aktual Pengujian Poin I

| Skenario | Hasil |
| --- | --- |
| Edit ID `4` dengan email tidak valid | Redirect kembali ke ID `4`; email error dan nilai nama, semester, prodi, serta checkbox CSS yang dikirim tetap tampil |
| Update dengan `contact_id=abc` | Redirect ke halaman kontak; pesan ID tidak valid tampil; formulir dan tombol simpan tidak ditampilkan |
| Update ID `999999` dengan field valid | Pesan record tidak ditemukan tampil; formulir dan tombol simpan tidak ditampilkan |

Seluruh uji Poin I mendapat HTTP `200` pada halaman hasil redirect. Uji memakai input tidak valid atau ID yang tidak tersedia sehingga tidak menjalankan perubahan database.

## Verifikasi Poin J

- Mode tambah menampilkan aksi hidden `tambah`, tombol **Kirim**, dan **Batal**.
- Mode edit record ID `4` menampilkan aksi hidden `update`, `contact_id=4`, tombol **Simpan Perubahan**, dan **Batal**.
- Tautan Edit tersedia pada daftar READ.
- Pengiriman update berhasil mengarahkan kembali ke halaman READ, yang memuat nilai terbaru.
- Membuka ulang mode edit untuk ID yang sama memuat nilai terbaru ke dalam formulir.
- Data pengujian dipulihkan ke nilai semula setelah verifikasi.

### Hasil Aktual Pengujian Poin J

| Skenario | Hasil |
| --- | --- |
| Mode tambah | HTTP `200`; aksi `tambah`, tombol Kirim/Batal, dan 4 tautan Edit pada daftar tampil |
| Mode edit ID `4` | HTTP `200`; aksi `update`, hidden ID `4`, tombol Simpan Perubahan, dan data record terisi |
| Update sementara ID `4` | HTTP `200` setelah redirect ke `index.php#contact`; nama, email, dan pesan baru terlihat pada halaman READ |
| Buka edit setelah update | HTTP `200`; formulir edit memuat nama terbaru dan tombol Simpan Perubahan |
| Pemulihan data uji | Record ID `4` dikembalikan ke data awal; dua record database tetap tersedia |

Data sementara Poin J adalah nama `Uji P14 J`, email `uji-p14j@example.com`, semester `6`, tanggal `2026-12-14`, jenis pesan `saran`, minat `HTML, CSS`, prodi `TI`, dan pesan `Verifikasi READ Poin J`. Setelah hasil READ dan prefill edit diverifikasi, record ID `4` dipulihkan ke `aufa dwiiiiiii`, `Ghanwnwe@gmail.com`, semester `2`, tanggal `2026-12-07`, jenis pesan `pertanyaan`, minat `HTML`, prodi `SI`, pesan `dfwqqefv`.

Pengujian update Poin H menggunakan nama `Uji P14 H`, email `uji-p14h@example.com`, semester `6`, tanggal `2026-12-14`, jenis pesan `saran`, minat `HTML, CSS`, prodi `TI`, dan pesan `Uji PRG Poin H`. Setelah uji, record dikembalikan ke baseline `aufa dwiiiiiii`, email `Ghanwnwe@gmail.com`, semester `2`, tanggal `2026-12-07`, jenis pesan `pertanyaan`, minat `HTML`, prodi `SI`, dan pesan `dfwqqefv`.

## Verifikasi Poin B

- Direktori P13 tetap menjadi baseline dan tidak mengalami perubahan.
- File `index.php`, `koneksi.php`, `fungsi.php`, `script.js`, `style.css`, dan `db_pwd_2611500001.sql` pada P14 identik dengan versi P13 berdasarkan pembanding hash file.
- Aset `img/Foto-Profil.jpg` pada P14 identik dengan aset P13.
- Apache Laragon aktif dan aplikasi P14 merespons HTTP `200` pada `http://2611500001-pwd-ti1a-2627o.test/pertemuan-14/index.php`.
- Judul halaman yang diterima adalah `Profil Mahasiswa`.
- MySQL aktif dan basis data `db_pwd_2611500001` beserta tabel `tbl_kontak_2611500001` tersedia.
- Pemeriksaan awal menemukan satu record pada tabel kontak.
- Sintaks PHP P14 untuk `index.php`, `koneksi.php`, dan `fungsi.php` lolos pemeriksaan dengan PHP `8.1.10`.

## Pemahaman Poin C

### CREATE dan READ yang Dipertahankan

- CREATE tetap menerima input melalui `POST` dan menyimpan record baru menggunakan prepared statement `INSERT`.
- READ mengambil seluruh data dengan `SELECT` untuk menampilkan daftar kartu dan tabel.
- Tautan Edit mengirim primary key melalui parameter GET `id` dan fragment `#contact`.
- Nilai edit dimuat dengan prepared statement `SELECT ... WHERE id = ?`.

### UPDATE yang Akan Diimplementasikan

1. Formulir mengirim aksi tersembunyi `tambah` atau `update`.
2. Mode update mengirim juga primary key `contact_id`.
3. Nilai POST dinormalisasi dengan `trim()`, sedangkan minat dibatasi pada `HTML` dan `CSS`.
4. Server memvalidasi nama, email, semester, tanggal, jenis pesan, minat, prodi, dan pesan.
5. Primary key diverifikasi sebagai bilangan bulat positif sebelum dipakai.
6. Record diperiksa menggunakan `SELECT id FROM tbl_kontak_2611500001 WHERE id = ?`.
7. Perubahan disimpan menggunakan prepared statement `UPDATE`.
8. Statement memakai sembilan parameter: delapan nilai field dan satu `id` pada kondisi `WHERE`.
9. SQL tidak dibentuk dengan penggabungan langsung nilai POST.

### PRG, Session, dan Penanganan Hasil

- Nilai lama dan daftar kesalahan disimpan pada session ketika validasi gagal.
- Pesan berhasil/gagal disimpan sebagai flash message session.
- Setelah POST, halaman dialihkan kembali melalui `header("Location: ...")` agar refresh tidak mengulang request.
- UPDATE berhasil diarahkan ke `index.php#contact`.
- UPDATE gagal validasi atau operasi diarahkan kembali ke `index.php?id={id}#contact`.
- Flash message dan nilai lama hanya diambil sekali, lalu session dibersihkan.

### Kondisi Formulir

- Tanpa parameter `id`: mode tambah dan tombol Kirim/Batal ditampilkan.
- `id` valid dan record ditemukan: mode edit dan tombol Simpan Perubahan ditampilkan.
- `id` tidak valid: pesan kesalahan ditampilkan dan formulir diblokir.
- `id` valid tetapi record tidak ditemukan: pesan record tidak ditemukan ditampilkan.

## Verifikasi Poin D

- Formulir tambah mengirim hidden `aksi=tambah`.
- Formulir edit mengirim hidden `aksi=update` dan `contact_id=<id>`.
- Atribut `data-validation="contact"` diterapkan pada mode tambah maupun edit.
- Formulir edit tidak lagi memblokir pengiriman dengan `onsubmit="return false;"`.
- Mode tambah menampilkan tombol **Kirim** dan **Batal**.
- Mode edit menampilkan tombol **Simpan Perubahan** dan **Batal**.
- Pengiriman edit belum menyimpan perubahan pada Poin D; pemeriksaan dan penyimpanan `UPDATE` dilanjutkan pada Poin berikutnya.
- Pengujian HTTP mode tambah menghasilkan status `200` dengan hidden `aksi=tambah`, tombol **Kirim**, dan tombol **Batal**.
- Pengujian HTTP mode edit pada record valid ID `4` menghasilkan status `200` dengan hidden `aksi=update`, hidden `contact_id`, dan tombol **Simpan Perubahan**.
- Pemeriksaan HTML memastikan pembatas `onsubmit="return false;"` tidak lagi ada pada Poin D.

### Hasil Aktual Pengujian Poin E

| Pengujian POST | Location redirect | Hasil |
| --- | --- | --- |
| `aksi=lain` | `index.php#contact` | HTTP `302`; pesan `Aksi formulir tidak valid.` tampil |
| `aksi=update&contact_id=abc` | `index.php#contact` | HTTP `302`; pesan `ID data tidak valid.` tampil |
| `aksi=update&contact_id[]=1` | `index.php#contact` | HTTP `302`; primary key berbentuk array ditolak |
| `aksi=update&contact_id=4` | `index.php?id=4#contact` | HTTP `302`; redirect menuju record edit ID `4` |

## Verifikasi Poin E

- Permintaan selain POST tetap memuat halaman dengan alur GET/READ yang tersedia.
- Nilai `aksi` dibatasi hanya `tambah` atau `update`.
- Aksi selain dua nilai tersebut menghasilkan pesan `Aksi formulir tidak valid.`.
- Aksi `update` mewajibkan `contact_id` berupa bilangan bulat positif.
- `contact_id=abc`, `0`, dan nilai array ditolak sebagai `ID data tidak valid.`.
- Update dengan primary key valid sementara dialihkan ke URL record edit pada Poin E.
- Penyimpanan nilai perubahan belum dijalankan pada Poin E; operasi SQL `UPDATE` dilanjutkan pada Poin G.

## Verifikasi Poin F

- Semua nilai teks dinormalisasi dengan `trim()`.
- Checkbox `minat[]` dibatasi pada `HTML` dan `CSS`.
- Nilai minat duplikat dihilangkan.
- Nama divalidasi 3 sampai 50 karakter.
- Email harus format valid dan maksimal 255 karakter.
- Semester harus bilangan bulat dari 1 sampai 14.
- Tanggal harus format `YYYY-MM-DD` dan tanggal kalender valid.
- Jenis pesan dibatasi `pertanyaan` atau `saran`.
- Minat minimal satu nilai.
- Prodi dibatasi `SI` atau `TI`.
- Pesan wajib diisi dan maksimal 300 karakter.
- Validasi gagal menyimpan `contact_form_errors` dan `contact_form_old` pada session.
- Aksi tambah tetap mempertahankan INSERT P13.
- Aksi update masih belum menjalankan SQL `UPDATE`; operasi tersebut dilanjutkan pada Poin G.

## Verifikasi Poin G

- UPDATE valid pertama memeriksa keberadaan record menggunakan `SELECT id ... WHERE id = ?`.
- Record valid dijalankan melalui prepared statement `UPDATE`.
- Statement update memakai sembilan parameter bertipe `ssisssssi`.
- Kegagalan prepare/bind/execute mencatat error ke log PHP dan menyimpan pesan kegagalan pada session.
- Update berhasil mengarahkan ke `index.php#contact`.
- Update gagal atau record tidak ditemukan mengarahkan kembali ke `index.php?id={id}#contact`.

### Hasil Aktual Pengujian Poin G

| Pengujian | HTTP/Redirect | Hasil |
| --- | --- | --- |
| Update valid record ID `4` | `302` ke `index.php#contact` | Data berubah sesuai input uji |
| Record ID `999999` dengan data valid | `302` ke `index.php?id=999999#contact` | Record tidak ditemukan, data tidak berubah |

Pengujian UPDATE sementara menggunakan nama `Uji P14 G`, email `uji-p14g@example.com`, semester `5`, tanggal `2026-12-14`, jenis pesan `saran`, minat `HTML, CSS`, prodi `TI`, dan pesan `Uji UPDATE Poin G`. Setelah diverifikasi, record ID `4` dikembalikan ke nilai baseline `aufa dwiiiiiii`, email `Ghanwnwe@gmail.com`, semester `2`, tanggal `2026-12-07`, jenis pesan `pertanyaan`, minat `HTML`, prodi `SI`, dan pesan `dfwqqefv`.

### Hasil Aktual Pengujian Poin F

| Pengujian | HTTP/Redirect | Hasil |
| --- | --- | --- |
| Tambah dengan nama, email, semester, tanggal, jenis pesan, prodi, dan pesan tidak valid | `302` ke `index.php#contact` | Pesan nama, email, semester, dan tanggal tampil |
| Update ID `4` dengan seluruh nilai valid | `302` ke `index.php?id=4#contact` | Validasi berhasil; record database tetap tidak berubah |
| Minat `HTML`, `HTML`, dan `CSS` | Aksi update valid | Nilai duplikat HTML dihilangkan pada pemrosesan |

Pemeriksaan database setelah pengujian Poin F tetap menemukan record ID `4` dengan data awal `aufa`, email `Ghanwnwe@gmail.com`, semester `2`, tanggal `2026-12-07`, minat `HTML`, prodi `SI`, dan pesan `dfwqqefv`. Dengan demikian Poin F belum mengubah data.

## Hasil Pengujian

### Ringkasan Pengujian Akhir Poin K

| Area | Hasil akhir |
| --- | --- |
| Sintaks PHP | `index.php`, `koneksi.php`, dan `fungsi.php` lolos `php -l` dengan PHP `8.1.10` |
| CREATE | Data sementara berhasil disimpan dan tampil pada READ; record uji dihapus setelah verifikasi |
| READ | Kartu dan tabel menampilkan record; tautan Edit membawa primary key |
| UPDATE | Perubahan record ID `4` berhasil; nilai terbaru terlihat pada READ dan prefill edit |
| Validasi | Input invalid ditolak; pesan error dan old input tampil kembali |
| Primary key | ID tidak valid memblokir formulir; record tidak ditemukan menampilkan pesan khusus |
| PRG/session | Update mengembalikan HTTP `302` ke GET; pesan sukses tampil sekali dan tidak muncul pada refresh selanjutnya |
| Kondisi akhir database | Dua record tersedia: ID `4` dan ID `9`; record ID `4` dipulihkan ke nilai sebelum pengujian |
| Ekspor | `db_pwd_nim.sql` memuat database, struktur tabel, primary key, auto increment, dan data akhir |

Pengujian CREATE menggunakan email unik `p14-k-test-20261214@example.test`; data tersebut berhasil muncul pada halaman READ, kemudian record uji ID `10` dihapus. Pengujian akhir memastikan hanya dua record tersisa. Pengujian UPDATE sementara juga dipulihkan sebelum ekspor database dibuat.

File ekspor dibuat dari database lokal menggunakan `mysqldump` pada 14 Desember 2026. Ekspor memuat tabel `tbl_kontak_2611500001` dan data record ID `4` serta `9`. Dump berisi `DROP TABLE IF EXISTS`; saat mengimpor dump ke database yang sudah berisi data, struktur dan data tabel tersebut akan diganti.

## Menjalankan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Jika menyiapkan database dari ekspor final, impor `db_pwd_nim.sql` melalui MySQL/phpMyAdmin. Dump membuat database `db_pwd_2611500001` dan tabel `tbl_kontak_2611500001`.
3. Pastikan konfigurasi pada `koneksi.php` cocok dengan kredensial MySQL lokal.
4. Buka `http://2611500001-pwd-ti1a-2627o.test/pertemuan-14/index.php`.
