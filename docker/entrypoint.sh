#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Sesuaikan port Apache dengan env PORT dari Render
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Pastikan direktori writable tersedia
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache

# Symlink public/storage untuk gambar avatar, galeri, artikel, dan logo
if [ ! -e public/storage ]; then
    php artisan storage:link --no-interaction
fi

# Cache konfigurasi setelah env vars Render tersedia
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan migrasi otomatis
php artisan migrate --force

# Jalankan seeder hanya jika SEED_DATABASE=true DAN tabel users masih kosong
if [ "${SEED_DATABASE:-false}" = "true" ]; then
    php artisan tinker --execute='if (\App\Models\User::query()->count() === 0) { \Illuminate\Support\Facades\Artisan::call("db:seed", ["--force" => true]); echo "Database seeded.\n"; } else { echo "Skip seeding: data already exists.\n"; }'
fi

# Pastikan Apache (www-data) punya izin tulis setelah artisan selesai
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground