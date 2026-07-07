FROM php:8.2-apache

LABEL maintainer="CSU OWASP Top10 2025 Course"
LABEL description="Reflected + Stored XSS 留言板靶機(含自動管理員機器人)" version="2.0"

# 安裝無頭瀏覽器機器人所需(以 apt 安裝,離線相依較穩)
RUN apt-get update && apt-get install -y --no-install-recommends \
        chromium chromium-driver python3 python3-selenium \
    && rm -rf /var/lib/apt/lists/*

COPY src/ /var/www/html/
COPY _files/entrypoint.sh /entrypoint.sh
COPY _files/bot.py /bot.py

RUN chmod +x /entrypoint.sh \
    && mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
