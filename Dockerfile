FROM php:8.2-cli-alpine

WORKDIR /app

COPY vulnerable.php home.php payload.php /app/

EXPOSE 8888

# Enable RFI for demo only: allow include() of remote URLs (DANGEROUS in production)
CMD ["php", "-d", "allow_url_include=1", "-d", "allow_url_fopen=1", "-S", "0.0.0.0:8888", "-t", "/app"]
