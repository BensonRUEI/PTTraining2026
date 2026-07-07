FROM python:3.12-slim

LABEL maintainer="CSU OWASP Top10 2025 Course"
LABEL description="Server-Side Template Injection (Flask/Jinja2) 靶機" version="1.0"

RUN pip install --no-cache-dir flask

COPY src/ /app/
COPY _files/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

WORKDIR /app
EXPOSE 5000

ENTRYPOINT ["/entrypoint.sh"]
