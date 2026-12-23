FROM php:8.4-apache

# Set default port for Render (overridden at runtime if $PORT is provided)
ENV PORT=10000

# Configure ServerName and ensure index.php is the default entry point
RUN printf "ServerName localhost\nDirectoryIndex index.php index.html\n" > /etc/apache2/conf-available/portal.conf \
    && a2enconf portal

# Copy application source into Apache document root
COPY . /var/www/html/

# Ensure proper read permissions for Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000

# Bind Apache to 0.0.0.0:$PORT (fallback 10000) at container startup
CMD ["/bin/sh", "-c", "PORT=${PORT:-10000}; sed -i \"s/Listen 80/Listen 0.0.0.0:${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
