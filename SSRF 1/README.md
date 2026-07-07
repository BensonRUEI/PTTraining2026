# SSRF 1

## 題目詳情
- **Server-Side Request Forgery training**

## 考點
- SSRF(對應 OWASP 2025 A01:Broken Access Control,SSRF 已併入本類)

## 說明
「網址預覽工具」由伺服器代抓使用者提供的 URL,未限制目標位址。
內部 API `internal.php` 僅允許本機(127.0.0.1)存取,其回應含 flag。

## 目標
利用 SSRF 讓前台伺服器代為呼叫內部 API,取得 flag。
(額外練習:嘗試 `file://` 協定讀取本機檔案)

## 部署
```bash
docker compose up -d --build   # http://127.0.0.1:8090
```

## 版權
CSU OWASP Top 10 2025 教育訓練
