FROM php:8.4.10-cli

# Dependências do sistema
RUN apt-get update && apt-get install -y \
    supervisor \
    libzip-dev unzip git curl libpng-dev libonig-dev libxml2-dev \
    libbrotli-dev \
    pkg-config \
    && pecl install brotli \
    && docker-php-ext-enable brotli \
    && docker-php-ext-install pdo pdo_mysql zip mbstring exif pcntl bcmath

# Instalação do Swoole
RUN pecl install swoole && docker-php-ext-enable swoole

# Copia o Composer da imagem oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Diretório de trabalho
WORKDIR /var/www

# Copia o código do projeto
COPY . .

# Instala dependências PHP
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Copia configuração do Supervisor
COPY ./supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Porta exposta
EXPOSE 8000

# Comando padrão
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf", "-n"]
