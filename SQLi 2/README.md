# SQL Injection 2 (Blind)

## 題目詳情
- **Boolean-based Blind SQL Injection training(SQLite)**

## 考點
- Blind SQLi / sqlmap 自動化(對應 OWASP 2025 A05:Injection)

## 說明
新聞內容頁 `news.php?id=` 為數字型注入,但頁面只回應「文章存在 / 查無此文章」,
無法直接顯示查詢結果,需以布林盲注逐字元推斷。flag 藏在 `secret` 資料表。

## 目標
以手動布林盲注或 `sqlmap` 取出 `secret` 表中的 flag。

## 部署
```bash
docker compose up -d --build   # http://127.0.0.1:8086
```

## 版權
CSU OWASP Top 10 2025 教育訓練
