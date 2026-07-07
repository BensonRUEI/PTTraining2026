#!/bin/sh
FLAG=${FLAG:-CTFTraining{test_flag}}
# 將 flag 寫入 admin 專用設定,admin.php 會用它作為 admin(機器人)的 cookie 值
echo "<?php \$ADMIN_FLAG = '$FLAG'; ?>" > /var/www/html/flag_config.php
chown www-data:www-data /var/www/html/flag_config.php
chmod 640 /var/www/html/flag_config.php

unset FLAG
export FLAG=not_flag

# 啟動「管理員機器人」(背景),它會定期以本機瀏覽器巡邏留言板並觸發 XSS
python3 /bot.py > /var/log/bot.log 2>&1 &

exec apache2-foreground
