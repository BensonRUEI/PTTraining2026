# OS Command Injection 1

## 題目詳情
- **作業系統命令注入(OS Command Injection)training**

## 考點
- Command Injection(對應 OWASP 2025 A05:Injection)

## 說明
網頁設計者做了一個「網路連線檢測工具」,讓使用者輸入 IP 後由伺服器執行 `ping`。
但輸入未經任何過濾即串接進 shell 指令,可被注入任意系統命令。

## 目標
讀取伺服器上的 `/flag.txt`。

## 部署
```bash
docker compose up -d --build
# 造訪 http://127.0.0.1:8087
```

## 版權
CSU OWASP Top 10 2025 教育訓練
