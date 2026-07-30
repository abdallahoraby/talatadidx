# Custom WordPress Dockerfile
# Use this if you need to extend the base WordPress image
# (e.g. add PHP extensions, custom configs, etc.)

FROM wordpress:latest

# Install additional PHP extensions (optional)
RUN docker-php-ext-install opcache

# Custom PHP config for better performance
RUN { \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=8'; \
    echo 'opcache.max_accelerated_files=4000'; \
    echo 'opcache.revalidate_freq=2'; \
    echo 'opcache.fast_shutdown=1'; \
    echo 'opcache.enable_cli=1'; \
} > /usr/local/etc/php/conf.d/opcache-recommended.ini

# Increase upload size limit
RUN { \
    echo 'upload_max_filesize = 1024M'; \
    echo 'post_max_size = 1024M'; \
    echo 'memory_limit = 1024M'; \
    echo 'max_execution_time = 300'; \
} > /usr/local/etc/php/conf.d/uploads.ini

EXPOSE 80
