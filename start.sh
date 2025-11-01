#!/bin/sh

echo "=== Iniciando configuración personalizada ==="

# Configurar Nginx para archivos grandes
echo "Configurando límites de Nginx..."

# Modificar nginx.conf principal
if [ -f /etc/nginx/nginx.conf ]; then
    echo "Modificando /etc/nginx/nginx.conf"
    sed -i '/http {/a \    client_max_body_size 50M;' /etc/nginx/nginx.conf
fi

# Buscar todos los archivos .conf en /etc/nginx
find /etc/nginx -type f -name "*.conf" | while read conf_file; do
    echo "Procesando: $conf_file"
    if grep -q "server {" "$conf_file"; then
        sed -i '/server {/a \    client_max_body_size 50M;' "$conf_file"
    fi
done

echo "=== Configuración completada ==="

# Ejecutar el comando original que Nixpacks usaría
exec "$@"
