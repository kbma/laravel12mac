FROM php:8.3-apache
# Activer mod_rewrite pour Laravel
RUN a2enmod rewrite
# Installer dépendances système et extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libjpeg-dev libfreetype6-dev libonig-dev libxml2-dev \
    build-essential \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd
# Installer Node.js v20 via NodeSource
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs
# Forcer npm version 11
RUN npm install -g npm@11
# Vérifier versions
RUN node -v   # devrait afficher v20.x
RUN npm -v    # devrait afficher 11.x
# Installer Composer (dernière version)
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer
# Définir le répertoire de travail
WORKDIR /var/www/html
# Configurer Apache pour pointer vers le dossier "public" de Laravel
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
