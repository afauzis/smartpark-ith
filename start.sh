#!/bin/sh
sed -i "s/80/${PORT:-10000}/g" /etc/apache2/ports.conf /etc/apache2/sites-available/*.conf
printf '%s' "$FIREBASE_CREDENTIALS_JSON" > /var/www/html/storage/app/firebase-auth.json
printf '%s' "$AIVEN_CA_CERT" > /var/www/html/storage/app/ca.pem
chown www-data:www-data /var/www/html/storage/app/firebase-auth.json /var/www/html/storage/app/ca.pem
php artisan storage:link || true
php artisan migrate --force || true
apache2-foreground
