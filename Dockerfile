# Builds the app for hosting. You don't need this file on your own computer.

FROM node:24-bookworm-slim AS node

FROM dunglas/frankenphp:1-php8.5 AS base
RUN install-php-extensions pdo_pgsql pdo_mysql zip
WORKDIR /app

# Install packages and build the Vue files.
FROM base AS build
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm
ENV COMPOSER_ALLOW_SUPERUSER=1
# The name shown in the browser tab.
ENV VITE_APP_NAME="Russel Pilan"
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
RUN npm ci --no-audit --no-fund
RUN npm run build && rm -rf node_modules

# Keep only what the running app needs.
FROM base
COPY --from=build /app /app
# Render refuses to start a program that has special permissions, and the app does not need any.
RUN setcap -r /usr/local/bin/frankenphp
CMD ["sh", "docker/start.sh"]
