# Cyber Garud Samhita (साइबर गरुड़ संहिता)
# Production Container: PHP 8.3 + Apache + Python 3 FastAPI ThreatTrace Engine
FROM php:8.3-apache

# Install SQLite3, Python3, supervisor, curl
RUN apt-get update && apt-get install -y \
    sqlite3 \
    libsqlite3-dev \
    python3 \
    python3-pip \
    python3-venv \
    supervisor \
    curl \
    && docker-php-ext-install pdo pdo_sqlite \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Point Apache DocumentRoot to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Allow .htaccess rewrites
RUN printf "<Directory /var/www/html/public>\n    Options Indexes FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n" >> /etc/apache2/apache2.conf

WORKDIR /var/www/html

# Copy project files
COPY . /var/www/html/

# Python Virtualenv for ThreatTrace
RUN python3 -m venv /opt/venv && \
    /opt/venv/bin/pip install --no-cache-dir fastapi uvicorn pydantic python-multipart requests

# Set storage permissions
RUN mkdir -p /var/www/html/storage/database /var/www/html/storage/sessions /var/www/html/storage/logs && \
    chown -R www-data:www-data /var/www/html/storage && \
    chmod -R 775 /var/www/html/storage

# Supervisor configuration for dual process execution
RUN printf "[supervisord]\nnodaemon=true\n\n[program:apache2]\ncommand=/usr/sbin/apache2ctl -D FOREGROUND\nautostart=true\nautorestart=true\n\n[program:threattrace]\ncommand=/opt/venv/bin/uvicorn app.main:app --host 127.0.0.1 --port 8001\ndirectory=/var/www/html/threattrace-service\nautostart=true\nautorestart=true\n" > /etc/supervisor/conf.d/supervisord.conf

EXPOSE 80 8001

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
