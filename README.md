# To-Do List App (UTS Pemrograman Web II)

Kode sumber aplikasi ini dibuat oleh Nathan Alvino Fam pada 2026 untuk mengerjakan perbaikanUTS Pemrograman Web II.

## Identitas
- **Nama:** Nathan Alvino Fam
- **NIM:** 202359201014

## Fitur Aplikasi
- Mencatat tugas dan tenggat waktu.
- Menandai tugas sebagai selesai.
- Menghapus & mengedit tugas yang belum selesai.
- Filter riwayat tugas yang sudah selesai berdasarkan tanggal.
- Laporan jumlah tugas yang harus diselesaikan di hari-hari mendatang.

## Cara Instalasi
1. Clone repositori ini.
2. Jalankan `composer install`.
3. Salin `.env.example` ke `.env` dan atur `DB_CONNECTION=sqlite`.
4. Buat file `database.sqlite` di folder `database/`.
5. Jalankan `php artisan migrate`.
6. Jalankan `php artisan serve`.
