# Security Misconfiguration 1

## 題目詳情
- **Security Misconfiguration training**

## 考點
- 安全設定錯誤(對應 OWASP 2025 A02)

## 說明
網站存在多項設定錯誤:
- 開啟了目錄列出(Directory Listing)
- `robots.txt` 洩漏了敏感路徑 `/backup/`
- `/backup/` 內留有備份檔 `config.php.bak`(含 DB 密碼與 flag)
- `info.php` 曝露 `phpinfo()`

## 目標
從外洩的備份檔中找出 flag。

## 部署
```bash
docker compose up -d --build   # http://127.0.0.1:8091
```

## 版權
CSU OWASP Top 10 2025 教育訓練
