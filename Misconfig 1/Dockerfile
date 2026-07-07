FROM php:8.2-apache

LABEL maintainer="CSU OWASP Top10 2025 Course"
LABEL description="Security Misconfiguration:目錄列出/備份檔外洩/phpinfo 靶機" version="1.1"

COPY src/ /var/www/html/
COPY _files/entrypoint.sh /entrypoint.sh

# 刻意開啟目錄列出(模擬錯誤設定)。以獨立 conf 明確開啟,確保生效。
RUN printf '<Directory /var/www/html/>\n    Options +Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n    IndexOptions FancyIndexing\n</Directory>\n' > /etc/apache2/conf-available/lab-indexes.conf \
    && a2enconf lab-indexes \
    && a2enmod autoindex \
    && chmod +x /entrypoint.sh \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
