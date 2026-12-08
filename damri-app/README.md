# DAMRI – Website Informasi Layanan

Website informasi layanan DAMRI berbasis web yang dikembangkan menggunakan Laravel. Project ini dibuat untuk menyediakan informasi layanan transportasi kepada pengguna.

## Teknologi
- Laravel
- PHP
- MySQL
- Google Maps API

## Cara Menjalankan Project

1. Clone repository ini.
2. Masuk ke folder `damri-app`.
3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file `.env.example` menjadi `.env`.
5. Atur konfigurasi database pada file `.env`.
6. Generate application key:

   ```bash
   php artisan key:generate
   ```

7. Jalankan migration:

   ```bash
   php artisan migrate
   ```

8. Jalankan website:

   ```bash
   php artisan serve
   ```

9. Buka alamat localhost yang muncul di terminal.

## Google Maps API

Website menggunakan Google Maps API. Siapkan API key sendiri melalui Google Cloud Console dan tambahkan sesuai konfigurasi project.

Jangan menggunakan atau membagikan API key pribadi yang sudah terekspos.

## Catatan

Project ini merupakan aplikasi berbasis Laravel. Pastikan PHP, Composer, dan database sudah terpasang sebelum menjalankan project.addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
