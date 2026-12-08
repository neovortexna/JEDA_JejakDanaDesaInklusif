# JejakDana: kode Laravel

Platform digitalisasi dan audit publik berbasis Stage-Based Transparency (SBT) untuk Kelurahan Karangrejo.
Butuh PHP 8.2+, Laravel 11 atau lebih baru. Tampilan memakai Blade dan satu berkas CSS (tanpa Vite/Node).

## Pasang
1. Salin isi folder ini ke dalam proyek Laravel Anda (gabungkan; timpa `database/seeders/DatabaseSeeder.php`).
2. Tambahkan ke `.env`:
   ```
   APP_LOCALE=id
   APP_TIMEZONE=Asia/Jakarta
   ADMIN_PASSWORD=isi-sandi-panjang-yang-acak
   ```
3. Jalankan:
   ```
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```
4. Buka http://127.0.0.1:8000 . Admin di /admin/masuk.

## Peta jalur
- `/` Beranda · `/proyek` Jelajah · `/proyek/{slug}` Detail · `/peta` Peta
- `/lapor` kirim bukti · `/laporan` Pusat Laporan · `/lacak` lacak kode · `/metodologi`
- `/admin` verifikasi laporan, publikasi dokumen, tambah termin, maju tahap (dicek dokumen wajib)

## Catatan penting
- Data seeder adalah SIMULASI. Hanya Dana Kelurahan Rp200 juta (KMK 366/2025) dan nama wilayah yang mengacu sumber publik.
- Koordinat proyek dan nomor RW harus dicek ulang di OpenStreetMap.
- Peta memakai Leaflet dari unpkg. Bila peta kosong karena atribut `integrity` ditolak, hapus atribut itu di `resources/views/peta.blade.php`.
- Sebelum hosting: `APP_DEBUG=false`, `APP_ENV=production`, gunakan MySQL/PostgreSQL bila SQLite tidak tersedia di hosting.
- Kode belum dijalankan di sini (tanpa PHP). Uji semua halaman setelah dipasang.
