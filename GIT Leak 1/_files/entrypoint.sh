#!/bin/sh
# 在網站根目錄建立一個「不小心把 .git 一起部署上線」的版本庫。
# flag 被 commit 後又刪除,但仍留在 git 歷史 -> 可用 git-dumper 還原後挖出。
FLAG=${FLAG:-CTFTraining{test_flag}}

export HOME=/root
cd /var/www/html

# 重要:映像在 build 期已把 /var/www/html 改為 www-data 所有,
# 但本腳本以 root 執行 git,新版 git 會擋「dubious ownership」。
# 必須先把此目錄標記為 safe,commit 才會成功。
git config --global --add safe.directory /var/www/html
git config --global user.email "dev@corp.local"
git config --global user.name  "dev"

# 若尚未有任何 commit(全新或先前建置失敗),就(重)建版本庫
if ! git rev-parse --verify HEAD >/dev/null 2>&1; then
    rm -rf .git
    git init -q
    # 工程師誤留的資料庫設定(誘餌)
    printf '<?php\n$DB_HOST="db.internal";\n$DB_USER="app_admin";\n$DB_PASS="S3cr3t_db_pw_2024";\n// TODO: 上線前把帳密移到環境變數\n' > config.php
    # 機密檔(內含 flag)—— 先 commit
    echo "$FLAG" > secret.txt
    git add -A
    git commit -q -m "initial commit: portal + db config + secret"
    # 之後「刪除」機密檔(但它仍留在歷史中)
    git rm -q secret.txt
    git commit -q -m "remove secret.txt (secrets should not be committed)"
fi

chown -R www-data:www-data /var/www/html

unset FLAG
export FLAG=not_flag

exec apache2-foreground
