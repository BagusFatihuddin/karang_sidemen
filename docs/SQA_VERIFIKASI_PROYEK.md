# Verifikasi SQA Proyek Pokdarwis

Catatan ini memverifikasi draf laporan SQA/SQC terhadap isi repositori pada 13 November 2026. Instruksi pada gambar tugas menjadi ruang lingkup pekerjaan; isi dokumen laporan yang sudah ada diperlakukan sebagai draf untuk diperiksa, bukan sebagai hasil yang otomatis benar. Catatan ini membedakan temuan dari kode, rancangan pengujian, dan eksekusi yang benar-benar berhasil.

## Ringkasan

Proyek sudah memiliki tes otomatis untuk logika booking, promo, token review, daftar destinasi, dan pengiriman review. Ada 28 metode tes pada lima file tes. Namun, eksekusi PHPUnit dari lingkungan ini gagal sebelum tes dimulai karena PHPUnit tidak dapat membuka bootstrap `vendor/autoload.php`; karena itu belum ada hasil PASS/FAIL yang sah untuk dilaporkan. Skenario dalam draf yang diberi label PASS harus disebut sebagai hasil eksekusi hanya setelah dijalankan pada lingkungan yang dapat membaca bootstrap.

## Temuan versi dan standar

- `composer.json` mensyaratkan Laravel `^13.8`, `php artisan --version` melaporkan Laravel Framework 13.12.0, dan PHP lokal adalah 8.4.20. Perbarui metadata laporan yang masih menyebut Laravel 11 dan PHP 8.3 agar sesuai dengan repositori saat ini.
- PHPUnit yang terpasang melaporkan versi 12.5.28; draf menyebut 12.5.12.
- ISO/IEC 25010:2023 menetapkan sembilan karakteristik model kualitas produk. Draf menyebut delapan, memakai nomenklatur revisi baru seperti Interaction Capability dan Flexibility, tetapi tidak memuat Safety. Pilih edisi yang diminta dosen secara eksplisit. Jika memakai edisi 2023, tambahkan Safety dan evaluasi keterkaitannya dengan sistem. [Referensi resmi ISO](https://www.iso.org/standard/78176.html)

## Pemetaan kriteria tugas ke bukti proyek

| Kriteria | Bukti yang ada | Status verifikasi |
| --- | --- | --- |
| Analisis model dan standar kualitas | Draf laporan membahas karakteristik ISO/IEC 25010, metrik, dan gap proyek | Perlu diselaraskan ke edisi standar dan versi stack aktual |
| SQAP dan instrumen audit kode | Draf berisi rencana QA dan checklist coding, keamanan, performa | Ada sebagai dokumen; klaim status perlu dikaitkan ke bukti/berkas konkret |
| Black-box testing | `tests/Feature/DestinationApiTest.php` dan `tests/Feature/ReviewSubmissionTest.php` menguji respons API dan validasi | Kode tes tersedia; eksekusi belum terverifikasi |
| Decision table dan state transition | Draf memetakan token review, promo, booking, dan review | Perlu membedakan aturan bisnis dari transisi yang benar-benar ditegakkan aplikasi |
| White-box testing | Tes memeriksa cabang token expired/used/valid, promo aktif/tanggal, dan validasi API | Ada contoh branch-oriented; angka coverage belum diukur |
| Unit testing | 3 file unit test, 14 metode tes | Tes tersedia; eksekusi belum terverifikasi |

## Inventaris test suite

| File | Jenis | Metode tes | Fokus |
| --- | --- | ---: | --- |
| `tests/Unit/ReviewTokenTest.php` | Unit | 5 | token dapat dipakai, dipakai/expired, format token, expiry |
| `tests/Unit/BookingTest.php` | Unit | 4 | pembuatan kode, format, keunikan, relasi destinasi |
| `tests/Unit/PromoTest.php` | Unit | 5 | promo aktif, nonaktif, tanggal mulai/akhir, evergreen |
| `tests/Feature/DestinationApiTest.php` | Feature | 5 | ping, destinasi aktif, filter tipe, detail tidak aktif/tidak ada |
| `tests/Feature/ReviewSubmissionTest.php` | Feature | 9 | submit valid, token invalid/expired/used, batas rating dan teks |
| **Total** |  | **28** | 14 unit dan 14 feature |

Angka ini berasal dari inspeksi metode `@test` pada lima berkas saat verifikasi. Ini bukan jumlah tes yang lulus.

## Hasil percobaan eksekusi

Perintah `php artisan test --compact` berhenti sebelum menjalankan tes dengan pesan:

```text
Cannot open bootstrap script "D:\LaravelProjects\pokdarwis\vendor\autoload.php"
```

File bootstrap memang ada dan dapat dimuat melalui `php -r "require 'vendor/autoload.php';"`, tetapi proses pemeriksaan keterbacaan yang dipakai PHPUnit gagal di lingkungan eksekusi ini. Jangan ubah hasil ini menjadi klaim bahwa tes lulus. Jalankan kembali `php artisan test` pada terminal lokal yang memiliki akses baca normal ke direktori `vendor`, lalu catat jumlah lulus/gagal dan pesan kegagalan.

## Koreksi yang diperlukan pada draf laporan

1. **Bab I:** pilih ISO/IEC 25010:2011 (delapan karakteristik) atau ISO/IEC 25010:2023 (sembilan karakteristik). Jangan mencampur jumlah dan terminologi dari dua edisi.
2. **Metadata:** ganti Laravel 11/PHP 8.3/PHPUnit 12.5.12 dengan versi terverifikasi atau jelaskan bahwa angka tersebut merujuk ke lingkungan produksi yang berbeda. Versi saat verifikasi: Laravel 13.12.0, PHP 8.4.20, PHPUnit 12.5.28.
3. **Bab IV – Promo:** tabel kebenaran perlu memodelkan `is_active` dan dua syarat tanggal sebagai kondisi terpisah. Untuk promo aktif, promo tampil hanya bila tanggal mulai kosong atau tidak melewati hari ini, dan tanggal akhir kosong atau tidak mendahului hari ini. Kasus “aktif + tanggal mulai di masa depan + tanggal akhir di masa lalu” harus tidak tampil.
4. **Bab IV – Booking:** status yang tersedia di UI adalah `pending`, `confirmed`, `cancelled`, dan `completed` (`BookingForm.php`, `BookingsTable.php`). Aksi tabel membatasi konfirmasi ke pending, selesai ke confirmed, dan pembatalan ke pending/confirmed. Model tidak menegakkan state machine secara mandiri dan form edit menyediakan pilihan status; tulis bahwa state transition adalah aturan alur admin, bukan invariant model yang sudah sepenuhnya dikunci.
5. **Bab VI:** rincian yang sesuai repositori adalah 5 tes Destination API dan 9 tes Review Submission. Jumlah aktual 28 metode tes, bukan 34+ yang disebut sebagai target. Tandai angka target terpisah dari angka yang sudah ada.
6. **Kesimpulan/rekomendasi:** hapus klaim “hampir tidak ada test otomatis” dan rekomendasi untuk mulai membuat semua tes seolah belum ada. Ganti dengan “28 metode tes tersedia, tetapi eksekusi dan coverage belum terverifikasi”; prioritaskan perbaikan lingkungan runner, perluasan cakupan endpoint/aturan state, dan pencatatan hasil aktual.
7. **Black-box:** tabel draf berisi banyak skenario yang belum tampak pada file feature test saat ini—misalnya upload foto, throttle, filter rating/sort review, dan variasi halaman. Labeli sebagai skenario rancangan sampai ada tes/hasil yang membuktikannya.
8. **White-box:** analisis jalur dapat dijadikan dasar desain, tetapi jangan menyatakan persentase branch coverage tanpa menjalankan instrumentasi coverage. Jalur kegagalan 10 percobaan duplikat pada `Booking::generateBookingCode()` juga belum diuji oleh `BookingTest` yang tersedia.

## Audit kode terarah

- **Security:** endpoint submit review menggunakan `throttle:10,10`; token dibuat dengan `random_bytes(32)`, memiliki expiry, dan ditandai terpakai setelah review tersimpan. Review disimpan dalam `DB::transaction`.
- **Functional suitability:** endpoint destinasi mengembalikan daftar aktif dan filter tipe diuji pada feature test. Pengujian belum mencakup seluruh endpoint yang ada.
- **Maintainability/testability:** logika token tersedia di `ReviewToken::isUsable()` dan pembuatan kode di `Booking::generateBookingCode()`, sehingga bisa diuji unit. Validasi token masih diduplikasi antara `ReviewController::show()` dan `store()` sesuai temuan draf.
- **Reliability:** pengiriman review menulis review dan mengubah token dalam transaksi DB. Upload foto dilakukan sebelum transaksi; jika penulisan DB gagal setelah upload sukses, media bisa tertinggal di penyimpanan cloud. Catat sebagai risiko audit untuk penanganan kompensasi/pembersihan.
- **Performance:** controller publik memakai cache dan pagination pada daftar. Target waktu respons dan klaim coverage performa masih berupa target karena belum ada hasil load test.

## Checklist penutupan tugas

- [ ] Tetapkan edisi ISO/IEC 25010 yang akan dinilai.
- [ ] Revisi metadata, tabel decision, state transition, angka tes, kesimpulan, dan label PASS pada draf laporan.
- [ ] Jalankan seluruh test suite pada mesin yang dapat membaca `vendor/autoload.php`; simpan output lulus/gagal.
- [ ] Tambahkan tes untuk cabang keputusan yang belum ada, terutama batas tanggal promo, kegagalan generator setelah 10 tabrakan, dan skenario upload/throttle bila dicantumkan sebagai hasil.
- [ ] Jika laporan menyebut coverage, aktifkan driver coverage dan ukur; jangan gunakan target sebagai hasil.
