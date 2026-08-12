#!/bin/sh
set -e

php artisan config:clear || true

exec "$@"
