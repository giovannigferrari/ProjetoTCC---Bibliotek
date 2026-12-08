#!/bin/sh

set -eu

PORT="${PORT:-10000}"

# Configurar porta do Render
printf 'Listen %s\n' "$PORT" > /etc/apache2/ports.conf

# Configurar Apache para Laravel
cat > /etc/apache2/sites-available/000-default.conf <<APACHE
<VirtualHost *:${PORT}>
    ServerName localhost

    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
        DirectoryIndex index.php
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
APACHE

cd /var/www/html

# Descobrir pacotes Laravel
php artisan package:discover --ansi

# Configurar armazenamento
php artisan storage:link --force

# Iniciar Apache
exec apache2-foreground
