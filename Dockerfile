FROM dunglas/frankenphp:1-php8.3 AS base
WORKDIR /app
RUN install-php-extensions pdo_pgsql pgsql mbstring xml zip gd bcmath intl opcache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --optimize-autoloader --no-interaction

FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
COPY --from=base /app/vendor ./vendor
RUN npm run build

FROM base AS final
COPY . .
COPY --from=assets /app/public/build ./public/build
COPY Caddyfile /etc/caddy/Caddyfile
COPY docker-RUN printf "upload_max_filesize=10M\npost_max_size=20M\n" > /usr/local/etc/php/conf.d/uploads.ini
ENTRYPOINT.sh /usr/local/bin/docker-RUN printf "upload_max_filesize=10M\npost_max_size=20M\n" > /usr/local/etc/php/conf.d/uploads.ini
ENTRYPOINT.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-RUN printf "upload_max_filesize=10M\npost_max_size=20M\n" > /usr/local/etc/php/conf.d/uploads.ini
ENTRYPOINT.sh \
    && chmod +x /usr/local/bin/docker-RUN printf "upload_max_filesize=10M\npost_max_size=20M\n" > /usr/local/etc/php/conf.d/uploads.ini
ENTRYPOINT.sh \
    && APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA= composer dump-autoload --optimize --no-dev --no-interaction \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/app/public storage/app/private storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache
RUN printf "upload_max_filesize=10M\npost_max_size=20M\n" > /usr/local/etc/php/conf.d/uploads.ini
ENTRYPOINT ["/usr/local/bin/docker-RUN printf "upload_max_filesize=10M\npost_max_size=20M\n" > /usr/local/etc/php/conf.d/uploads.ini
ENTRYPOINT.sh"]
