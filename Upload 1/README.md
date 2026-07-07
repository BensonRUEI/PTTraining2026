# File Upload 1 (Webshell)

## 題目詳情
- **任意檔案上傳 → Webshell training**

## 考點
- 檔案上傳漏洞(對應 OWASP 2025 A05:Injection / A04 設計面)

## 說明
頭像上傳功能只驗證瀏覽器送出的 `Content-Type`(可竄改),
未檢查真實副檔名與內容,可上傳 `.php` webshell 並在 `uploads/` 下執行。

## 目標
上傳 webshell,執行系統指令讀取 `/flag.txt`。

## 部署
```bash
docker compose up -d --build   # http://127.0.0.1:8093
```

## 版權
CSU OWASP Top 10 2025 教育訓練
