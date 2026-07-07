#!/bin/sh
# 將 FLAG 寫入檔案系統,模擬伺服器上的敏感檔案
FLAG=${FLAG:-CTFTraining{test_flag}}
echo "$FLAG" > /flag.txt
chmod 644 /flag.txt

# 清除環境變數,避免被 phpinfo / env 直接讀走
unset FLAG
export FLAG=not_flag

exec apache2-foreground
