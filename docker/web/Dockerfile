# Imagen base oficial de PHP 8.2 con servidor Apache incluido.
FROM php:8.2-apache

# Actualiza el índice de paquetes del sistema e instala dependencias necesarias
# libpq-dev: librerías de desarrollo para PostgreSQL, requeridas por pdo_pgsql
# docker-php-ext-install: script incluido en la imagen de PHP para compilar extensiones.
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Copia el código del frontend desde el host al directorio raíz de Apache
# /var/www/html es el DocumentRoot por defecto en Apache.
COPY frontend/ /var/www/html/

# Copia el código del backend al subdirectorio correspondiente
COPY backend/ /var/www/html/backend/

# Asigna permisos al usuario www-data (usuario con el que corre Apache)
# Esto evita problemas de acceso a archivos en tiempo de ejecución.
RUN chown -R www-data:www-data /var/www/html

# Expone el puerto 80 del contenedor (Apache escucha en este puerto).
EXPOSE 80
