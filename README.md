# Prequisites

PHP (v.^8.3) dan Composer (v.^2.7) sudah terinstall di PC masing-masing.

# Development

## Newcomer 🚅🚅

1. Ketik _command_ `git clone: https://`[{personal_access_token}](https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/managing-your-personal-access-tokens#personal-access-tokens-classic)`@github.com/monster-data-asia/psycho-app.git`.
2. Ketik _command_ `composer install` dan `npm install`.
3. bikin `.env` file mandiri.
4. Ketik command `php artisan key:generate` (untuk generate API KEY di environment file).
5. ubah .env file bagian koneksi ke DB, ganti _username_ sama nama DB nya sesuai yang ada di local masing”.
6. Ketik _command_ `php artisan migrate`.
7. Ketik _command_ `php artisan make:filament-user`, untuk membuat _user_ baru.
8. Ketik _command_ `php artisan shield:install`, untuk membuat _role_ dan _permission_ _user_ (pilih option yes jika ada _prompt_ option).
9. Buka 2 terminal, lalu masing-masing jalankan command `php artisan serve` dan `npm run dev`.
10. Aplikasi running 🎉, akses di `localhost:8000`

## Veteran 👨🏻‍🏭👨🏻‍🏭

1. Lakukan _fetch_ seperti biasa pada git.
2. Ketik _command_ `composer install` atau `npm install` jika ada _package_ baru.
3. Ketik _command_ `php artisan migrate` jika ada _migrations_ baru.
4. Buka 2 terminal, lalu masing-masing jalankan command `php artisan serve` dan `npm run dev`.
5. Aplikasi running 🎉, akses di `localhost:8000`
