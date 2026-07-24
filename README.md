# Aplikasi Uji Kompetensi Pemrogram Junior

Aplikasi web berbasis PHP Laravel untuk memenuhi tugas uji kompetensi Pemrogram Junior.

## Fitur

- Minimal 5 tampilan: Beranda, Tentang, Kontak, Data Peserta, Pendaftaran, Detail/Edit Peserta, Sertifikat.
- OOP: `Student` model, `StudentController`, `CertificateController`, dan `CertificateService`.
- Database MySQL: tabel `students` melalui migration atau file SQL.
- Library pihak ketiga: `barryvdh/laravel-dompdf` untuk cetak sertifikat PDF.

## Cara Menjalankan di XAMPP

1. Salin folder `junior-programmer-app` ke `htdocs` XAMPP.
2. Buka terminal di folder proyek.
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`.
5. Jalankan `php artisan key:generate`.
6. Buat database MySQL bernama `uji_junior_programmer` lewat phpMyAdmin, atau import `database/uji_junior_programmer.sql`.
7. Jika memakai migration, jalankan `php artisan migrate --seed`.
8. Akses aplikasi melalui `http://localhost/junior-programmer-app/public`.

## Halaman Penting

- `/` Beranda.
- `/tentang` Informasi aplikasi.
- `/kontak` Kontak LSP.
- `/peserta` Data peserta.
- `/peserta/create` Form pendaftaran.
- `/sertifikat/{id}` Halaman sertifikat.
- `/sertifikat/{id}/pdf` Cetak PDF.

## Catatan

Dependensi Laravel tidak disertakan dalam folder ini karena harus dipasang melalui Composer. Jika koneksi internet tersedia, `composer install` akan mengunduh Laravel dan DomPDF sesuai `composer.json`.
