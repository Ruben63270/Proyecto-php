# Imagen base oficial de PHP con Apache
FROM php:8.2-apache

# Copiar todos los archivos del proyecto al servidor web
COPY . /var/www/html/

# Exponer el puerto 80
EXPOSE 80
