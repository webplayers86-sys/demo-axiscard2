FROM php:8.3-apache
WORKDIR /var/www/html
COPY index.php application.php submit-enquiry.php privacy.php terms.php ./
COPY includes/ includes/
COPY assets/ assets/
EXPOSE 80
