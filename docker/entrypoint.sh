#!/bin/bash

# Ensure CI4 writable directory has proper permissions
if [ -d "/var/www/html/writable" ]; then
    chmod -R 777 /var/www/html/writable
fi

exec "$@"
