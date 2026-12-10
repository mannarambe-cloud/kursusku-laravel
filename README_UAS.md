# KursusKu — Project UAS Akhir

Project ini merupakan project Laravel yang disesuaikan dengan instruksi UAS pada dokumen `UAS PROJECT AKHIR 16`.

## Fitur UAS yang tersedia

1. **Audit Log Aktivitas Admin/Operator**
   - Pencatatan otomatis melalui event model `created`, `updated`, dan `deleted`.
   - Mencatat Course, Participant, dan Enrollment.
   - Menyimpan nama pengguna, role, aksi, modul, record ID, deskripsi, IP address, dan waktu.
   - Halaman `/audit-logs` menyediakan filter aksi, modul, dan nama pengguna.
2. **Foto dan detail Course**
   - Form tambah/edit Course menyediakan deskripsi, cover, icon, dan video singkat.
   - Detail Course menampilkan media yang sudah diunggah.
   - Seeder menyediakan 10 data Course awal.
3. **Advanced Analytics Dashboard**
   - Dashboard utama menampilkan KPI yang dihitung dari database.
   - Grafik Enrollment per Course dan Trend Enrollment.
   - Halaman `/analytics` juga tersedia untuk tampilan analitik tersendiri.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- MySQL/MariaDB (misalnya melalui Laragon)
- Node.js dan NPM (opsional jika ingin membangun ulang asset frontend)

## Cara menjalankan di Laragon

1. Ekstrak folder `kursusku` ke `C:\laragon\www\kursusku`.
2. Buka terminal pada folder project.
3. Salin `.env.example` menjadi `.env`.
4. Buat database MySQL bernama `kursusku` melalui phpMyAdmin atau HeidiSQL.
5. Pastikan konfigurasi database pada `.env` sesuai, contoh:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kursusku
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan perintah:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan optimize:clear
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

8. Buka `http://127.0.0.1:8000`.

## Akun awal

Seeder membuat akun administrator:

- Email: `admin@kursusku.com`
- Password: `Admin12345`

Segera ubah password setelah login pertama. Jika akun tersebut sudah ada, seeder akan memperbarui akun dengan kredensial awal di atas.

## Catatan penting

- Folder `.env` tidak disertakan karena berisi konfigurasi lokal. Buat dari `.env.example`.
- File media Course tersimpan pada `storage/app/public/courses/` dan diakses melalui symbolic link `public/storage`.
- Grafik menggunakan Chart.js melalui CDN sehingga browser perlu koneksi internet saat membuka dashboard.
- Jika project dipindahkan ke komputer lain, jalankan `composer install` bila folder `vendor` tidak tersedia atau dependensinya tidak cocok.
- Jangan mengunggah file `.env` ke GitHub.

## Pengujian demo UAS yang disarankan

1. Login sebagai Admin, tambah Course, lalu periksa Audit Log untuk aksi CREATE.
2. Edit Course dan periksa aksi UPDATE.
3. Hapus Course sebagai Admin dan periksa aksi DELETE.
4. Ulangi tambah/edit/hapus Participant dan Enrollment; pastikan nama Admin/Operator dan role tercatat.
5. Uji filter Audit Log berdasarkan aksi, modul, dan nama pengguna.
6. Edit Course, unggah cover, icon, dan video, lalu buka halaman detail Course.
7. Buka Dashboard, bandingkan KPI dan kedua grafik dengan data Course/Enrollment di database.
8. Tambah atau ubah Enrollment, muat ulang Dashboard, dan tunjukkan bahwa angka analitik berubah mengikuti database.
