#!/bin/sh
FLAG=${FLAG:-CTFTraining{test_flag}}
# 將 flag 寫入外洩的備份設定檔(模擬工程師誤留 .bak)
cat > /var/www/html/backup/config.php.bak <<EOF
<?php
// 資料庫連線設定(正式環境用)
\$DB_HOST = 'db.internal';
\$DB_USER = 'app_admin';
\$DB_PASS = 'Sup3rS3cr3t_2024!';
// TODO: 上線前記得移除此備份檔
// FLAG: $FLAG
EOF
chown www-data:www-data /var/www/html/backup/config.php.bak

unset FLAG
export FLAG=not_flag

exec apache2-foreground
