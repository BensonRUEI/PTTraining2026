FROM php:8.2-apache

LABEL maintainer="CSU OWASP Top10 2025 Course"
LABEL description="Blind SQL Injection (SQLite) 靶機,供 sqlmap 練習" version="1.0"

COPY src/ /var/www/html/
COPY _files/entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh \
    && mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html \
    && chmod 777 /var/www/html/data

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
