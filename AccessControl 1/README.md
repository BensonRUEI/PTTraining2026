# Broken Access Control 1 (IDOR)

## 題目詳情
- **Insecure Direct Object Reference(IDOR)training**

## 考點
- Broken Access Control(對應 OWASP 2025 A01)

## 說明
會員系統以 `profile.php?id=` 顯示個人資料,但未驗證該 id 是否屬於登入者本人。
一般使用者 `guest`(uid=2)可透過竄改 id 讀取 `admin`(uid=1)的機密資料。

## 目標
以 guest/guest 登入後,越權讀取 admin(id=1)機密備註中的 flag。

## 部署
```bash
docker compose up -d --build   # http://127.0.0.1:8089
```

## 版權
CSU OWASP Top 10 2025 教育訓練
