FROM php:8.2-apache

LABEL maintainer="CSU OWASP Top10 2025 Course"
LABEL description="Authentication Failures:弱密碼/暴力破解/帳號列舉 靶機" version="1.0"

COPY src/ /var/www/html/
COPY _files/entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
