#!/bin/sh
FLAG=${FLAG:-CTFTraining{test_flag}}
echo "<?php \$INTERNAL_FLAG = '$FLAG'; ?>" > /var/www/html/flag_config.php
chown www-data:www-data /var/www/html/flag_config.php
chmod 600 /var/www/html/flag_config.php

unset FLAG
export FLAG=not_flag

exec apache2-foreground
