FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql

RUN a2enmod rewrite

RUN printf '<Directory /var/www/html>\n    CGIPassAuth On\n</Directory>\n' > /etc/apache2/conf-available/animeworld-auth.conf \
    && a2enconf animeworld-auth

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

WORKDIR /var/www/html

EXPOSE 80