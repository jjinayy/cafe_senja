## 1. Ringkasan 
Kak Rani seseorang pemilik cafe "Kedai Kopi Senja". Ia mempunyai keinginan untuk membuat website dan APK untuk usahanya, bertujuan untuk memudahkan sistem pemesanan cafe nya. Saya membuat  sistem sesuai dengan keinginan client. Web desktop untuk staf : Manajer & Kasir. Manajer bisa mengakses (bahan, menu, resep, stok masuk, laporan, impor CSV, harga supplier) dan Kasir mengakses (pesanan, status, struk, reset password pelanggan).


## 2. Teknologi 
PHP dengan Laravel 12, MYSQL database = cafe_senja, Blade dan Tailwind CSS lewat Vite, tidak ada teknologi APK karena APK tidak dibuat. Saya memilih teknologi ini karena yang sudah dipelajari adalah teknologi ini, supaya saya paham saya menggunakkan teknologi ini.


## 3. Cara Menjalankan Server
Pastikan MYSQL (XAMPP) sudah manyala dan "npm run build" juga sudah di jalankan supaya tampilan CSS muncul. Lalu, "php artisan serve" dan buka di browser "http://127.0.0.1:8000".


## 4. Cara Memasang APK
Tidak ada cara untuk memasang APK karena APK tidak dibuat. Waktu tidak cukup untuk melanjutkan ke APK.


## 5. Akun Uji 
USERNAME : kasir01
NAME : Kasir Uji
PW : Kasir#2026

USERNAME : manajer01
NAME : Manajer Uji 
PW : Manajer#2026


## 6. Letak Berkas 
Migrasi : database/migrations (php artisan migrate)
CSV data awal : database/data-awal (php artisan impor:data-awal atau lewat halaman Data dan harga di manajer)
Seeder akun database/seeders/AkunStafSeeder.php, PelangganSeeder.php (php artisan db:seed)
Seeder data demo : database/seeders/DemoSeeder.php (php artisan db:seed --class=DemoSeeder) sesudah impor CSV

Bahan yang disiapkan seeder demo : stok Susu UHT menjadi 0,3 liter (300 ml), dan seeder aman dijalankan ulang.


## 7. Keputusan Anda
Format nomor HP pelanggan : Diawali 08, lalu 8 sampai 13 angka (total 10-15 digit) huruf atau angka kurang dari 10 digit ditolak. Ini mengikuti aturan soal dan dengan batas yang masuk akal. 
Cara meyimpan harga transaksi : Nama menu, harga satuan, dan subtotal disalin ke detail_orderan saat pesanan dibuat. Supaya struk dan laporan pesanan yang lama tidak berubah saat harga menu berubah.
Pencocokan nama bahan salah ketik di resep.csv : Nama di normalkan dan di sesuaikan dengan isi yang ada di data. Ini bertujuan supaya tidak ada masalah dalam menautkan bahan.
Bahan di resep yang tidak terdaftar di bahan.csv : Tidak diimpor dan dilaporkan di halaman hasil impor. Ini menyesuaikan dengan aturan soal.
Batas minimum awal : 0 untuk semua bahan setelah impor. Ini menyesuaikan dengan aturan soal.
Nomor meja : Kasir juga mengisi nomor meja 1-10. Kasir memerlukan memilih nomor meja untuk menyiapkan pesanan.
Kategori menu : Disimpan sebagai teks pada tabel menu. Karena master_kategori_menu.csv tidak diwajibkan sebagai tabel sendiri.
Reset passsword pelanggan oleh kasir : Kasir memasukkan nomor HP; sistem membuat password sementara 8 karakter, menandai wajib ganti, dan mengeluarkan semua token. Ini menyesuaikan dengan aturan soal 
Cara menangani supplier gagal : Semua kegagalan menghasilkan fallback ke harga terakhir. Supaya sistem tetap berfungsi saat layanan mati atau API key salah.


## 8. Lembar Self Cek
Butir 01 = YA
Butir 02 = YA
Butir 03 = YA
Butir 04 = YA
Butir 05 = YA
Butir 06 = YA
Butir 07 = YA
Butir 08 = YA
Butir 08 = YA
Butir 09 = YA
Butir 10 = YA
Butir 11 = YA
Butir 12 = TIDAK 
Butir 13 = TIDAK 
Butir 14 = TIDAK

## 9. Belum Selesai/Keterbatasan 
APK tidak dibuat karena keterbatasan waktu 

## 10. Referensi dan Bantuan 
- Dokumentasi Laravel 12 (laravel.com/docs/12.x): untuk migrasi, validasi, middleware, dan seeder.
- Dokumentasi Tailwind CSS (tailwindcss.com/docs): untuk tampilan.
- Asisten AI (Claude): saya pakai untuk menjelaskan konsep, memberi contoh kode, dan membantu mencari penyebab error. Kode yang saya terima saya tulis sendiri ke proyek, saya uji di laptop saya, dan sebagian saya perbaiki setelah muncul error.
