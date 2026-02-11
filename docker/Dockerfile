FROM php:8.4-apache-bookworm

# Copy Apache site configuration
COPY apache-site.conf /etc/apache2/sites-available/php-challenge.conf

# Install system dependencies and PHP extensions required by CodeIgniter 4
RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    unzip \
    git \
    curl \
    nodejs \
    npm \
    && docker-php-ext-install \
        mysqli \
        pdo_mysql \
        intl \
        mbstring \
        zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Custom PHP settings
COPY php/php.ini /usr/local/etc/php/conf.d/custom.ini

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Enable required Apache modules and configure the site
RUN a2enmod rewrite headers \
    && a2dissite 000-default \
    && a2ensite php-challenge

# Trust bind-mounted repo (suppresses Git dubious ownership warning)
RUN git config --global --add safe.directory /var/www/html

WORKDIR /var/www/html

# Entrypoint to fix writable permissions on bind-mounted volumes
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["entrypoint.sh"]
CMD ["apachectl", "-D", "FOREGROUND"]
