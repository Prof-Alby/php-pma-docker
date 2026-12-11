FROM php:8.3-apache

# Installa librerie di sistema e estensioni PHP richieste da phpMyAdmin e PDO
RUN apt-get update && apt-get install -y --no-install-recommends \
    curl \
    unzip \
    openssl \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) mysqli pdo pdo_mysql zip gd \
    && rm -rf /var/lib/apt/lists/*

    # Abilita mod_ssl e crea certificato autofirmato per test locali su localhost
RUN a2enmod ssl \
    && mkdir -p /etc/apache2/ssl \
    && openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
        -keyout /etc/apache2/ssl/selfsigned.key \
        -out /etc/apache2/ssl/selfsigned.crt \
        -subj "/CN=localhost"
        
# Scarica ed estrae phpMyAdmin in /usr/share/phpmyadmin
RUN curl -fsSL https://www.phpmyadmin.net/downloads/phpMyAdmin-latest-all-languages.tar.gz -o /tmp/pma.tar.gz \
    && mkdir -p /usr/share/phpmyadmin \
    && tar -xzf /tmp/pma.tar.gz -C /usr/share/phpmyadmin --strip-components=1 \
    && rm /tmp/pma.tar.gz

# Genera config.inc.php usando le variabili d'ambiente iniettate da Apache
RUN SECRET=$(php -r 'echo bin2hex(random_bytes(16));') \
    && printf '%s\n' \
        '<?php' \
        "\$cfg['blowfish_secret'] = '${SECRET}';" \
        "\$i = 0;" \
        "\$i++;" \
        "\$cfg['Servers'][\$i]['auth_type'] = 'cookie';" \
        "\$cfg['Servers'][\$i]['host'] = getenv('PMA_HOST') ?: 'db';" \
        "\$cfg['Servers'][\$i]['port'] = getenv('PMA_PORT') ?: '3306';" \
        "\$cfg['Servers'][\$i]['compress'] = false;" \
        "\$cfg['Servers'][\$i]['AllowNoPassword'] = false;" \
        "\$cfg['UploadDir'] = '';" \
        "\$cfg['SaveDir'] = '';" \
        > /usr/share/phpmyadmin/config.inc.php \
    && chown -R www-data:www-data /usr/share/phpmyadmin

# Configura Apache per ascoltare anche sulla porta 8080 e servire phpMyAdmin
COPY apache-pma.conf /etc/apache2/conf-available/phpmyadmin.conf
# RUN echo "Listen 8080" >> /etc/apache2/ports.conf
RUN a2enconf phpmyadmin