# KOSMETER — Meteran & Tagihan Kos Otomatis

> File ini adalah instruksi kerja untuk Claude Code. Baca seluruhnya sebelum menulis
> baris kode pertama. Bangun aplikasi ini seperti seorang full-stack developer
> profesional: rapi, teruji, dan siap dipakai orang non-teknis.

## 1. Konteks Masalah (jangan dilewati)

Pemilik kos dengan listrik per kamar harus keliling setiap awal bulan, memfoto atau
mencatat angka meteran tiap kamar, lalu menghitung selisih dikali tarif secara manual
di kalkulator, lalu menagih satu per satu lewat WhatsApp. Untuk 20 kamar ini memakan
setengah hari, dan salah hitung satu digit langsung berujung ribut dengan penghuni.

**Yang membuat aplikasi ini dipercaya adalah bukti.** Setiap tagihan listrik harus
menampilkan angka meteran bulan lalu, angka bulan ini, dan foto meterannya. Kalau
penghuni protes, pemilik cukup membuka satu layar.

## 2. Pengguna & Peran

| Peran | Siapa | Yang dia lakukan |
|---|---|---|
| `owner` | Pemilik kos | Kelola kamar, penghuni, tarif, catat meteran, terbitkan tagihan |
| `pengelola` | Penjaga kos | Catat meteran, catat pembayaran masuk |
| — | Penghuni | Buka link tagihannya sendiri berikut bukti foto meteran, tanpa login |

## 3. Ruang Lingkup MVP

### Masuk MVP
1. Master properti dan kamar (kode kamar, lantai, harga sewa, status: kosong/terisi/perbaikan).
2. Master penghuni + kontrak sewa (tanggal masuk, tanggal keluar, deposit, siklus tagih).
3. Pencatatan meteran per kamar per periode: angka meteran + foto + tanggal baca.
4. Perhitungan otomatis: `(angka_sekarang − angka_sebelumnya) × tarif_per_kwh`,
   plus opsi biaya minimum atau abonemen.
5. Terbitkan tagihan bulanan gabungan: sewa + listrik + air + biaya lain (sampah, wifi).
6. Pencatatan pembayaran, termasuk pembayaran sebagian.
7. Halaman tagihan publik untuk penghuni (link + QR) lengkap dengan foto meteran.
8. Dashboard: kamar terisi vs kosong, tagihan belum dibayar, konsumsi listrik per kamar,
   kontrak yang akan berakhir dalam 30 hari.
9. Generator pesan WhatsApp berisi rincian tagihan dan link.
10. Export rekap bulanan ke PDF dan Excel.

### Fitur pembeda yang wajib ada
- **Deteksi anomali pembacaan meteran.** Kalau angka baru lebih kecil dari angka
  sebelumnya, atau selisihnya lebih dari 3x rata-rata kamar itu, sistem menahan dan
  meminta konfirmasi. Ini menangkap salah ketik sebelum jadi tagihan yang salah.
- **Mode input massal.** Satu halaman berisi seluruh kamar untuk mencatat semua meteran
  dalam sekali jalan, menampilkan angka bulan lalu di sebelah kolom input, dan
  menghitung selisih secara live saat diketik.

### TIDAK masuk MVP (jangan dikerjakan)
- OCR foto meteran otomatis. Simpan fotonya sebagai bukti; angkanya tetap diketik
  manual. (Catat sebagai rencana fase 2 di README.)
- Integrasi sensor IoT / ESP32. Rancang tabel `meter_readings` agar punya kolom
  `source[manual|ocr|iot]` supaya siap, tapi jangan implementasikan sekarang.
- Payment gateway.
- Portal pencarian kos untuk calon penghuni.

## 4. Tech Stack (sudah ditetapkan, jangan diganti)

- Laravel 11 (PHP 8.2+)
- Livewire 3 + Blade
- Tailwind CSS 3 + Alpine.js seperlunya
- MySQL 8 (SQLite untuk testing)
- Laravel Breeze (stack Livewire)
- `intervention/image` untuk kompresi foto meteran
- `barryvdh/laravel-dompdf` untuk PDF, `maatwebsite/excel` untuk Excel
- Pest untuk testing

## 5. Data Model

```
users          : id, name, email, password, role[owner|pengelola]
properties     : id, name, address, electricity_rate, water_rate, currency_note
rooms          : id, property_id, code, floor, rent_price,
                 status[vacant|occupied|maintenance], facilities (json), note
tenants        : id, name, phone, id_card_number (nullable), emergency_contact, note
leases         : id, room_id, tenant_id, start_date, end_date (nullable), rent_price,
                 deposit, billing_day, status[active|ended]
meter_readings : id, room_id, period_label ("2026-08"), reading_value, previous_value,
                 usage_value, photo_path, read_at, source[manual|ocr|iot],
                 is_flagged, flag_reason, recorded_by
charges        : id, property_id, name ("Wifi", "Sampah"), amount,
                 type[fixed|per_room|optional], is_active
invoices       : id, lease_id, period_label, issued_at, due_date, total, paid_total,
                 status[unpaid|partial|paid], public_token, note
invoice_lines  : id, invoice_id, type[rent|electricity|water|other], description,
                 qty, unit_price, amount, meter_reading_id (nullable)
payments       : id, invoice_id, amount, paid_at, method[cash|transfer],
                 proof_path (nullable), recorded_by, note
```

Aturan integritas yang wajib ditegakkan:
- `usage_value` = `reading_value − previous_value`, dihitung sistem, **tidak pernah**
  diinput manual.
- `previous_value` diambil otomatis dari pembacaan periode sebelumnya untuk kamar itu.
  Untuk pembacaan pertama, pemilik mengisi angka awal saat setup kamar.
- Satu kamar hanya boleh punya satu pembacaan per periode (unique index
  `room_id + period_label`).
- Satu kamar hanya boleh punya satu lease aktif pada satu waktu. Validasi tumpang
  tindih tanggal.
- Baris listrik di tagihan wajib menyimpan `meter_reading_id`, supaya tagihan selalu
  bisa ditelusuri ke bukti fotonya.
- `invoices.paid_total` dan `status` dihitung ulang dari `payments` lewat observer.
- Uang disimpan sebagai integer rupiah.
- Foto meteran dikompres saat upload (maks sisi panjang 1600px, kualitas 80).

## 6. Alur Utama

**Catat meteran bulanan.** Pengelola buka halaman "Input Meteran" untuk periode
berjalan → tabel seluruh kamar terisi, tiap baris menampilkan angka bulan lalu →
ketik angka baru → selisih dan estimasi biaya muncul seketika di baris yang sama →
upload foto per kamar → simpan semua sekaligus. Baris yang anomali diberi tanda merah
dan tidak bisa disimpan sebelum dikonfirmasi.

**Terbitkan tagihan.** Owner pilih periode → sistem menyusun tagihan untuk seluruh
lease aktif (sewa + listrik dari pembacaan + air + biaya tetap) → preview total per
kamar dan total keseluruhan → konfirmasi → tagihan terbit dalam satu transaksi.

**Kirim & tagih.** Dari daftar tagihan, klik WhatsApp per penghuni → pesan siap kirim
berisi rincian dan link tagihan.

**Penghuni buka tagihan.** Link publik `/t/{public_token}` menampilkan rincian tagihan,
angka meteran sebelum dan sesudah, foto meteran, dan info rekening pembayaran.
Read-only, tanpa login.

## 7. Standar Engineering

1. Business logic di Action class (`RecordMeterReading`, `DetectReadingAnomaly`,
   `GenerateInvoicesForPeriod`, `RecordPayment`), bukan di komponen Livewire.
2. Uang sebagai integer rupiah. Tarif per kWh boleh desimal, tapi hasil akhir
   dibulatkan ke rupiah dengan aturan yang konsisten dan didokumentasikan.
3. Semua operasi multi-tabel dibungkus `DB::transaction()`.
4. Otorisasi lewat Policy: pengelola boleh mencatat, tidak boleh mengubah tarif atau
   menghapus tagihan.
5. Cegah N+1, `Model::preventLazyLoading()` saat lokal.
6. Seeder realistis: 1 properti, 20 kamar (17 terisi), 12 bulan riwayat pembacaan
   meteran dengan pola konsumsi yang wajar, tagihan campuran lunas/menunggak,
   dan sengaja sisipkan 1 pembacaan anomali untuk menguji deteksi.
7. Halaman input meteran harus enak dipakai di HP sambil berdiri di depan meteran:
   kolom angka besar, keyboard numerik, tombol kamera langsung.
8. Semua label UI dalam Bahasa Indonesia. Satu helper `rupiah()` untuk format nominal.

## 8. Testing (minimum yang harus lulus)

- `usage_value` dihitung benar dari selisih dua pembacaan berurutan.
- Pembacaan lebih kecil dari sebelumnya ditandai anomali, bukan langsung disimpan.
- Selisih lebih dari 3x rata-rata historis kamar ditandai anomali.
- Pembacaan kedua untuk kamar dan periode yang sama ditolak.
- Dua lease aktif dengan rentang tanggal tumpang tindih di satu kamar ditolak.
- Generate tagihan menghasilkan baris sewa + listrik + biaya tetap dengan total benar.
- Generate tagihan dua kali untuk periode sama tidak menghasilkan duplikat.
- Baris listrik selalu tertaut ke `meter_reading_id` yang benar.
- Pembayaran sebagian menghasilkan status `partial` dan sisa yang benar.
- Halaman tagihan publik hanya menampilkan data satu lease, tidak bocor ke kamar lain.

## 9. Urutan Pengerjaan

1. Setup Laravel + Breeze + Tailwind, konfigurasi database, commit awal.
2. Migration + model + factory + seeder seluruh tabel.
3. CRUD properti, kamar, penghuni, dan lease (termasuk validasi tumpang tindih).
4. Action `RecordMeterReading` + `DetectReadingAnomaly` + halaman input massal +
   testnya. **Ini fitur inti — kerjakan sampai benar-benar nyaman dipakai di HP.**
5. Upload dan kompresi foto meteran.
6. Action `GenerateInvoicesForPeriod` + halaman terbitkan tagihan + testnya.
7. Pencatatan pembayaran.
8. Halaman tagihan publik + QR.
9. Dashboard: okupansi, tunggakan, grafik konsumsi listrik per kamar, kontrak berakhir.
10. Generator pesan WhatsApp + export PDF/Excel.
11. Polish + README dengan langkah instalasi, kredensial demo, screenshot, dan
    catatan rencana fase 2 (OCR meteran dan integrasi sensor IoT).

Selesaikan satu langkah sampai benar-benar jalan sebelum lanjut. Commit di setiap
langkah dengan pesan yang jelas.

## 10. Definisi Selesai

Pemilik kos bisa mencatat meteran 20 kamar dari HP-nya dalam waktu kurang dari 10 menit,
menerbitkan seluruh tagihan bulan itu dengan satu klik, dan mengirimkan link tagihan ke
setiap penghuni. Ketika seorang penghuni protes soal tagihan listriknya, pemilik bisa
membuka satu layar yang menunjukkan angka meteran bulan lalu, bulan ini, dan foto
buktinya.
