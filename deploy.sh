#!/bin/sh
set -e

echo "🔧 Cachéando configuración..."
php artisan config:cache

echo "🔧 Cachéando rutas..."
php artisan route:cache

echo "🔧 Cachéando vistas..."
php artisan view:cache

echo "🔗 Creando enlace de storage..."
php artisan storage:link

echo "📦 Aumentando límite de subida a 50 MB..."
sed -i '/server {/a \        client_max_body_size 50M;' /nginx.conf
pkill -HUP nginx

echo "✅ Laravel optimizado y Nginx configurado."
