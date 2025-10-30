Red Social de Psicologia
# Laravel 12
# php 8.2


# vinvular a las carpeta publica
storage-link

# usuario
✅ Usuario que ejecuta Laravel/PHP:
Usuario: nobody
Grupo: nogroup
Eso significa que los directorios storage y bootstrap/cache deben pertenecer al usuario nobody dentro del contenedor para que Laravel pueda escribir.

✅ Solución — Asignar permisos correctos

Entra al contenedor de la app y ejecuta:
```bash
chown -R nobody:nogroup /app/storage /app/bootstrap/cache
chmod -R 775 /app/storage /app/bootstrap/cache
```
✅ Luego limpia caché de Laravel
```bash
php artisan cache:clear
php artisan config:cache
```
------

# 1️⃣ Ir a la carpeta base de tu proyecto Laravel
cd /etc/easypanel/projects/psiconet360/sis-pisconet360/code

# 2️⃣ Ver todas las carpetas y archivos (incluyendo ocultos)
ls -la

# 3️⃣ Ver solo carpetas
ls -d */

# 4️⃣ Listado recursivo completo
ls -R

# 5️⃣ Ver tamaños y fechas de archivos
ls -lh

# 6️⃣ Ir a la carpeta donde se suben las imágenes
cd storage/app/public

# 7️⃣ Ver todo el contenido de la carpeta de imágenes
ls -lh imagenes_posts

# 8️⃣ Listar todos los archivos (recursivo) en imagenes_posts
ls -lhR imagenes_posts

# 9️⃣ Volver a la carpeta base del proyecto
cd /etc/easypanel/projects/psiconet360/sis-pisconet360/code

# 🔹 Extra: ver la ruta completa de donde estás
pwd

# 🔹 Extra: buscar archivos por extensión (ej. jpg)
find . -type f -name "*.jpg"

# 🔹 Extra: buscar archivos por nombre
find . -type f -name "test2.txt"

--------
