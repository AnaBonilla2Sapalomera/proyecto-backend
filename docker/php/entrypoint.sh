#!/bin/sh

set -e

# Keep the named volume non-empty so Podman does not reset its owner when nginx mounts it.
touch /var/www/html/public/uploads/.volume-initialized
chown -R www-data:www-data /var/www/html/public/uploads
chmod 775 /var/www/html/public/uploads

exec docker-php-entrypoint "$@"
