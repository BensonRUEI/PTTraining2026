#!/bin/sh
FLAG=${FLAG:-CTFTraining{test_flag}}
echo "<?php \$SECRET_FLAG = '$FLAG'; ?>" > /var/www/html/flag_config.php
chown www-data:www-data /var/www/html/flag_config.php
chmod 600 /var/www/html/flag_config.php

# 移除舊 DB,確保每次啟動用最新 flag 重建
rm -f /var/www/html/data/news.db

unset FLAG
export FLAG=not_flag

exec apache2-foreground
