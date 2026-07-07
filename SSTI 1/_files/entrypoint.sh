#!/bin/sh
# 將 FLAG 寫入檔案系統,需透過 SSTI -> RCE 才能讀取
FLAG=${FLAG:-CTFTraining{test_flag}}
echo "$FLAG" > /flag.txt
chmod 644 /flag.txt

# 清除環境變數,避免經 {{config}} 或 environ 直接讀走
unset FLAG
export FLAG=not_flag

exec python /app/app.py
