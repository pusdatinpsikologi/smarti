# Development

1. Ketik command `git clone: https://`[{personal_access_token}](https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/managing-your-personal-access-tokens#personal-access-tokens-classic)`}@github.com/monster-data-asia/psycho_app.git`.
2. Ketik command `composer install`.
3. bikin `.env` file mandiri.
4. Ketik command `php artisan key:generate` (untuk generate API KEY di environment file).
5. ubah .env file bagian koneksi ke DB, ganti username sama nama DB nya sesuai yang ada di local masing”.
6. Ketik command `php artisan migrate`.
7. Ketik command `php artisan serve`.
8. Aplikasi running 🎉, akses di `localhost:8000`
