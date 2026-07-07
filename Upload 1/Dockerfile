FROM php:8.2-apache

LABEL maintainer="CSU OWASP Top10 2025 Course"
LABEL description="Arbitrary File Upload → Webshell 靶機" version="1.0"

COPY src/ /var/www/html/
COPY _files/entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh \
    && mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html \
    && chmod 777 /var/www/html/uploads

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
