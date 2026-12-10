#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --no-dev --prefer-dist
fi

php artisan key:generate --force --no-interaction

until php -r 'new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT"), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));' >/dev/null 2>&1; do
    echo "Waiting for MariaDB..."
    sleep 2
done

php artisan migrate --force --no-interaction

USER_COUNT=$(php -r '
$pdo = new PDO("mysql:host=".getenv("DB_HOST").";dbname=".getenv("DB_DATABASE").";port=".getenv("DB_PORT"), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));
echo $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
' 2>/dev/null || echo "0")

if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force --no-interaction
fi

exec "$@"
