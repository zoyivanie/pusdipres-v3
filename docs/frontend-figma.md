# Frontend Figma Pusdipres

Perubahan diterapkan langsung pada `resources/views/fe` dan `public/assets-fe/figma-home`. Folder arsip `Pusdipres-Frontend-Figma-v2 (1)` bukan folder yang dibaca Laravel. Controller, model, route, migrasi, dan database tidak diubah.

## Setelah mengambil branch ini

Jalankan dari folder proyek yang berisi `artisan`:

```sh
php artisan view:clear
php artisan test --filter=FigmaBladeCompilationTest
```

Muat ulang browser dengan Ctrl+F5. Aset baru tidak memerlukan npm build. Gunakan konfigurasi `.env` lokal dan database yang sudah ada.

## Cakupan

- Beranda, navigasi beserta dropdown, footer dan dialog layanan.
- Presidenpedia: kartu presiden, daftar isi/subbagian, narasi CMS, koleksi bagian aktif, pembesaran gambar, dokumen dan linimasa.
- Kunjungan: kalender, panduan dan formulir memakai field serta endpoint lama.
- Halaman/dialog login menggunakan endpoint autentikasi lama.
- Layout publik bersama memakai navigasi dan footer baru. Isi halaman publik lainnya masih menggunakan template yang ada.

Error `unexpected token "endif"` diperbaiki dengan memisahkan penutup directive beranda. Halaman presiden memakai blok PHP yang konsisten agar blok `@php` tidak menelan directive PHP inline sebelumnya. Tes regresi mengompilasi 12 template lengkap dan memeriksa hasil PHP-nya.

## Validasi dan batasan

Kompilasi diuji menggunakan Laravel 9.52.21 dan PHP 8.2.32 melalui pemeriksaan standalone yang setara dengan isi tes regresi; perintah PHPUnit belum dijalankan di aplikasi lengkap. Pratinjau browser memakai fixture pada lebar 1440, 768, dan 390 piksel. Pengujian menu, dialog, kalender, daftar isi, koleksi, serta pembesaran gambar berhasil tanpa error JavaScript.

Narasi, koleksi, dokumen dan linimasa menggunakan data CMS. Agenda mengikuti Event dari controller lama. Kontak kunjungan mengikuti akun pengguna; kuota tetap divalidasi server.

Detail Hubungi Kami dan Permintaan Studi belum sepenuhnya diverifikasi karena batas akses Figma. Permintaan Studi tetap membuka layanan lama. Belum diklaim identik dengan seluruh Figma. Login dan pengajuan dengan database produksi belum diuji. Periksa login, pencarian, pengajuan kunjungan, kritik/saran dan konten masing-masing presiden di lingkungan lokal/staging sebelum deploy.
