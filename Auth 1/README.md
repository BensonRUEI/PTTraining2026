# Authentication Failures 1

## 題目詳情
- **弱密碼 / 暴力破解 / 帳號列舉 training**

## 考點
- 認證失效(對應 OWASP 2025 A07)

## 說明
管理後台登入採用弱密碼,且:
- 無登入嘗試次數限制(無 rate limiting / 帳號鎖定)
- 帳號不存在與密碼錯誤回應不同訊息(帳號列舉)
已知管理員帳號為 `admin`。

## 目標
以字典檔對 `admin` 帳號進行暴力破解,登入後取得 flag。
(附 `_files/passwords.txt` 練習字典)

## 部署
```bash
docker compose up -d --build   # http://127.0.0.1:8092
```

## 版權
CSU OWASP Top 10 2025 教育訓練
