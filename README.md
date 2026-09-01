# KOSMETER — Meteran & Tagihan Kos Otomatis

Aplikasi pencatatan meteran listrik dan penagihan bulanan untuk kos dengan listrik
per kamar, dibangun dengan Laravel 11 + Livewire 3. Menjawab masalah yang paling
sering bikin ribut dengan penghuni: **"listrik saya kok segini, buktinya mana?"**

## Fitur Utama

- Master properti, kamar (kode, lantai, harga sewa, status kosong/terisi/perbaikan),
  penghuni, dan kontrak sewa (dengan validasi tanggal tumpang tindih per kamar).
- **Input meteran massal** — satu halaman berisi seluruh kamar, angka bulan lalu
  tampil di sebelah kolom input, selisih & estimasi biaya dihitung live saat diketik,
  upload foto meteran langsung dari kamera HP.
- **Deteksi anomali pembacaan meteran** — angka yang lebih kecil dari sebelumnya atau
  selisihnya >3x rata-rata historis kamar itu ditahan dan minta konfirmasi eksplisit
  sebelum tersimpan.
- Terbitkan tagihan bulanan gabungan (sewa + listrik dari pembacaan meteran + air +
  biaya tetap seperti wifi/sampah) untuk seluruh kontrak aktif sekali klik. Baris
  listrik selalu tertaut ke bukti pembacaan meterannya.
- Pencatatan pembayaran (boleh sebagian), status tagihan dihitung ulang otomatis.
- Halaman tagihan publik (`/t/{token}`) + QR code — penghuni bisa buka tanpa login,
  lengkap dengan angka meteran sebelum/sesudah dan foto buktinya.
- Dashboard: okupansi kamar, tunggakan terbesar, kontrak yang akan berakhir dalam
  30 hari, dan grafik ringkas konsumsi listrik per kamar.
- Generator pesan WhatsApp siap kirim berisi rincian tagihan + link.
- Export rekap bulanan ke PDF dan Excel.

## Tech Stack

Laravel 11, Livewire 3 + Breeze, Tailwind CSS 3 + Alpine.js, MySQL 8 (SQLite untuk
development/testing), barryvdh/laravel-dompdf, maatwebsite/excel,
simplesoftwareio/simple-qrcode, intervention/image, Pest.

## Instalasi

Butuh PHP 8.2+ (dengan ekstensi `gd` aktif untuk QR code), Composer, dan Node.js.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Secara default `.env` memakai SQLite (`database/database.sqlite`) supaya bisa
langsung jalan tanpa setup server database. Untuk produksi, ganti `DB_CONNECTION`
ke `mysql` dan isi kredensial `DB_HOST`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD`
di `.env`.

```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://localhost:8000`.

> Catatan: ekstensi PHP `gd` harus aktif (`extension=gd` di `php.ini`) supaya
> pembuatan QR code pada halaman tagihan berfungsi.

## Kredensial Demo

Seeder membuat 1 properti ("Kos Melati"), 20 kamar (17 terisi), 12 bulan riwayat
pembacaan meteran per kamar terisi (bulan berjalan sengaja dibiarkan kosong untuk
demo "Input Meteran"), 1 pembacaan anomali yang sengaja disisipkan, dan tagihan
campuran lunas/sebagian/menunggak.

| Peran | Email | Password |
|---|---|---|
| Owner | owner@kosmeter.test | password |
| Pengelola | pengelola@kosmeter.test | password |

Owner bisa mengubah tarif, menerbitkan/menghapus tagihan, dan mengelola kontrak.
Pengelola hanya bisa mencatat meteran dan pembayaran.

Penghuni tidak login — kirimkan link tagihan (`/t/{token}`) lewat tombol
**Kirim WhatsApp** di halaman detail tagihan.

## Menjalankan Test

```bash
php artisan test
```

## Struktur Penting

- `app/Actions/` — business logic inti: `RecordMeterReading`, `DetectReadingAnomaly`,
  `SaveLease`, `GenerateInvoicesForPeriod`, `RecordPayment`, `RecalculateInvoiceStatus`,
  `BuildWhatsappMessage`.
- `app/Observers/PaymentObserver.php` — sumber tunggal yang menghitung ulang
  `paid_total` dan `status` tagihan setiap kali pembayaran berubah.
- `app/Policies/` — otorisasi owner vs pengelola (pengelola boleh mencatat meteran
  & pembayaran, tidak boleh mengubah tarif, mengelola kontrak, atau menghapus tagihan).
- `app/Livewire/` — komponen halaman (dashboard, kamar, penghuni, kontrak, input
  meteran massal, tagihan, biaya, properti).
- `resources/views/public/` — halaman tagihan publik tanpa login.
- `resources/views/pdf/` — template export PDF (dompdf).

## Aturan Pembulatan Uang

Uang disimpan sebagai integer rupiah. Tarif per kWh boleh desimal (mis. Rp1.444,70),
tapi setiap baris tagihan dibulatkan ke rupiah terdekat dengan `round()` PHP standar
(round half away from zero) sebelum disimpan — lihat `GenerateInvoicesForPeriod`.

## Rencana Fase 2 (belum dikerjakan)

- **OCR foto meteran otomatis.** Saat ini foto hanya disimpan sebagai bukti; angka
  tetap diketik manual. Kolom `meter_readings.source` sudah menyediakan nilai
  `ocr` untuk diaktifkan nanti tanpa migration ulang.
- **Integrasi sensor IoT / ESP32.** Kolom `meter_readings.source` juga sudah
  menyediakan nilai `iot` untuk kamar yang meterannya dibaca otomatis oleh sensor.
- Payment gateway untuk pembayaran online oleh penghuni.
- Portal pencarian kos untuk calon penghuni.

## Definisi Selesai

- Pemilik kos bisa mencatat meteran 20 kamar dari HP dalam waktu <10 menit lewat
  halaman Input Meteran Massal.
- Seluruh tagihan bulan itu bisa diterbitkan dengan satu klik dari halaman
  Terbitkan Tagihan.
- Link tagihan bisa dikirim ke penghuni lewat tombol Kirim WhatsApp.
- Saat penghuni protes soal tagihan listriknya, pemilik cukup membuka satu layar
  (detail tagihan) yang menunjukkan angka meteran bulan lalu, bulan ini, dan foto
  buktinya.
