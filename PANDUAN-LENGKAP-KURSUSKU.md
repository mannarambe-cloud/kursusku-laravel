# PANDUAN KURSUSKU - VERSI DILENGKAPI

## Isi pembaruan
- Upload cover kursus, icon, dan video pengenalan.
- Form tambah dan edit kursus memakai `multipart/form-data`.
- Halaman detail menampilkan gambar dan pemutar video.
- Daftar kursus menampilkan kartu dengan cover dan icon.
- Audit log otomatis untuk CREATE, UPDATE, DELETE pada Course, Participant, Enrollment.
- Filter audit log berdasarkan nama pengguna, aktivitas, dan modul.
- Dashboard memiliki pintasan Audit Log dan Analytics.
- Seeder contoh berisi 10 kursus.
- Migration perbaikan aman untuk kasus tabel/kolom audit atau media belum tersedia.
- Warna tombol utama diseragamkan ke ungu.

## Penting sebelum mulai
1. Backup folder proyek KursusKu lama.
2. Backup database melalui phpMyAdmin (Export SQL). Jangan menjalankan `migrate:fresh` karena akan menghapus tabel dan data.
3. ZIP ini sengaja tidak menyertakan `.env`, `.git`, `vendor`, atau `node_modules`. Salin file `.env` dari proyek lama ke folder proyek baru. Jangan bagikan file `.env` dan jangan commit ke GitHub.

## Cara memasang di Laragon
1. Ekstrak folder `kursusku` dari ZIP ini ke `C:\laragon\www\kursusku` (atau gunakan folder sementara, lalu salin/merge file pembaruan ke folder proyek yang sedang dipakai).
2. Pastikan file `.env` proyek lama tetap ada pada root `kursusku`.
3. Buka Laragon, jalankan Apache/Nginx dan MySQL.
4. Buka Cmder, ketik:

```bash
cd C:\laragon\www\kursusku
```

5. Jika folder `vendor` tidak ada, jalankan:

```bash
composer install
```

6. Jalankan migration biasa, bukan fresh:

```bash
php artisan optimize:clear
php artisan migrate
```

Migration media dan audit akan memeriksa apakah tabel/kolom sudah ada. Jika tabel audit pernah tercatat di tabel `migrations` tetapi tabel fisiknya hilang, migration perbaikan akan membuatnya kembali.

7. Buat link penyimpanan file:

```bash
php artisan storage:link
```

Jika muncul pesan link sudah ada, itu tidak masalah. Pastikan folder `storage/app/public` dapat ditulis oleh PHP.

8. Bersihkan cache dan jalankan server:

```bash
php artisan optimize:clear
php artisan serve
```

9. Buka `http://127.0.0.1:8000`.

## Jika upload video gagal karena ukuran file
Aturan aplikasi membatasi video hingga 50 MB. PHP juga harus mengizinkan ukuran tersebut. Di Laragon buka Menu > PHP > php.ini, lalu sesuaikan:

```ini
upload_max_filesize = 60M
post_max_size = 65M
max_execution_time = 120
max_input_time = 120
```

Simpan php.ini, lalu restart Apache/Nginx dari Laragon. Gunakan video MP4 yang singkat agar upload lebih cepat.

## Cara menambah atau mengganti cover, icon, dan video
1. Login sebagai admin atau operator.
2. Buka Dashboard > Kelola Kursus.
3. Klik `+ Tambah Kursus` untuk kursus baru, atau tombol `Edit` pada kartu kursus.
4. Isi kode, nama, deskripsi, biaya, kuota, tanggal, dan status.
5. Pilih gambar cover (JPG/PNG/WEBP, maks. 5 MB), icon (JPG/PNG/WEBP, maks. 2 MB), dan video (MP4/MOV/WEBM/OGV, maks. 50 MB).
6. Klik Simpan. File akan disimpan di `storage/app/public/courses/images` atau `storage/app/public/courses/videos`.
7. Klik Detail untuk melihat cover, icon, deskripsi, dan video yang dapat diputar.
8. Untuk mengganti media, buka Edit, pilih file baru, lalu Simpan Perubahan. File lama akan dihapus otomatis. Centang pilihan Hapus jika ingin menghapus media tanpa menggantinya.

## Membuat minimal 10 kursus contoh
Seeder sudah memuat 10 data. Jika ingin menambah/memperbarui data contoh, jalankan:

```bash
php artisan db:seed --class=CourseSeeder
```

Perintah ini menggunakan `updateOrCreate` berdasarkan kode kursus. Jalankan hanya jika memang ingin memasukkan data contoh yang disediakan. Jangan jalankan `migrate:fresh`.

Jika sudah ada 10 kursus sendiri, tidak perlu menjalankan seeder.

## Pengujian Audit Log
1. Login sebagai admin/operator.
2. Tambah satu Course. Buka Audit Log dan pastikan muncul `CREATE` dengan modul `Course`.
3. Edit deskripsi atau nama Course. Pastikan muncul `UPDATE`.
4. Tambah Participant, edit Participant, lalu hapus Participant (admin). Pastikan event tercatat.
5. Tambah Enrollment, ubah statusnya, lalu hapus (admin). Pastikan `CREATE`, `UPDATE`, `DELETE` tercatat.
6. Coba filter berdasarkan aktivitas dan modul.

Catatan: event model Eloquent akan mencatat operasi yang dilakukan melalui model Eloquent. Perubahan langsung memakai SQL/query builder tidak memicu event model.

## Pengujian Analytics
1. Buka Dashboard > Advanced Analytics atau `/analytics`.
2. Pastikan KPI menghitung Course, Participant, Enrollment, kursus open, dan enrollment registered dari database.
3. Pastikan grafik Enrollment per Course dan Trend Enrollment tampil.
4. Tambahkan pendaftaran baru, muat ulang Analytics, dan pastikan angka berubah.

## Jika muncul error
- `Table audit_logs doesn't exist`: pastikan `php artisan migrate` berhasil, lalu cek database yang dipakai `.env` sama dengan database yang dibuka di phpMyAdmin.
- Gambar/video 404: jalankan `php artisan storage:link`, lalu cek `public/storage`.
- File terlalu besar: ikuti bagian konfigurasi `php.ini` di atas dan restart Laragon.
- Perubahan tampilan belum muncul: jalankan `php artisan optimize:clear`, lalu refresh browser dengan Ctrl+F5.
- Jangan menghapus tabel atau menjalankan `migrate:fresh` tanpa backup.

## Catatan teknis
Kode dibuat untuk struktur proyek Laravel 13 yang ada pada ZIP sumber. Sebelum digunakan, uji di salinan proyek dan database backup terlebih dahulu. Versi ini belum dapat diuji terhadap database Laragon milik pengguna dari lingkungan ini.
