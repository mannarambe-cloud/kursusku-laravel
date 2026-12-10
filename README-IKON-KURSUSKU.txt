KURSUSKU - PATCH IKON ESTETIK

Pembaruan pada paket ini:
- Empat ilustrasi ikon baru untuk Web, PHP, Laravel, dan UI.
- Ikon otomatis tampil di samping kode kursus walaupun belum upload ikon sendiri.
- Jika admin mengunggah icon_image, ikon upload tersebut tetap diprioritaskan.
- Kode kategori lain mendapat emoji fallback agar kolom Foto/Icon tidak kosong.
- Halaman publik menampilkan empat kartu kursus unggulan dengan ilustrasi yang serasi.
- Template tabel courses/results.blade.php juga menampilkan kolom Foto/Icon.

CARA MEMASANG
1. Backup folder proyek dan database lama terlebih dahulu.
2. Ekstrak ZIP ini ke C:\laragon\www\kursusku (atau folder proyek yang digunakan).
3. Jangan timpa file .env lama; salin .env lama ke folder baru jika diperlukan.
4. Buka Cmder pada folder proyek, lalu jalankan:
   php artisan storage:link
   php artisan optimize:clear
5. Buka ulang halaman dengan Ctrl+F5.

Tidak perlu menjalankan migrate:fresh. Paket ini tidak menghapus data database.
Jika project kamu memakai folder lain, sesuaikan lokasi ekstraknya.
