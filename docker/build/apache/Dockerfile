FROM php:8.3-apache

# Configuration des labels pour un starter pack professionnel
LABEL maintainer="Votre nom <votre.email@example.com>"
LABEL description="Symfony Starter Pack - Apache PHP 8.3 Container"
LABEL version="1.0"

ARG TIMEZONE="Europe/Paris"
ENV ACCEPT_EULA=Y
ENV DEBIAN_FRONTEND=noninteractive

# Installation des dépendances système + GD
RUN apt-get update && apt-get install -y \
    unzip \
    libzip-dev \
    curl \
    zip \
    wget \
    ssh \
    libssl-dev \
    libffi-dev \
    ca-certificates \
    nano \
    gnupg \
    gnupg2 \
    libicu-dev \
    unixodbc-dev \
    freetds-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    git \
    && rm -rf /var/lib/apt/lists/*

# Configuration des extensions PHP pour Symfony
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    zip \
    gd \
    intl \
    pdo \
    pdo_mysql \
    opcache \
    && docker-php-ext-enable zip gd intl opcache

# Modules Apache pour Symfony
RUN a2enmod ssl rewrite headers \
    && a2ensite default-ssl

# Installation de Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin --filename=composer

# Symfony CLI
RUN curl -1sLf 'https://dl.cloudsmith.io/public/symfony/stable/setup.deb.sh' | bash \
    && apt-get update \
    && apt-get install -y symfony-cli

# Configuration du timezone
RUN ln -snf /usr/share/zoneinfo/$TIMEZONE /etc/localtime && echo $TIMEZONE > /etc/timezone

# Définition du répertoire de travail
WORKDIR /var/www/symfony

# Exposition des ports
EXPOSE 80 443

# Commande de démarrage
CMD ["apache2-foreground"]
