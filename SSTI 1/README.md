# SSTI 1 (Server-Side Template Injection)

## 題目詳情
- **Server-Side Template Injection(Flask / Jinja2)training**

## 考點
- SSTI → RCE(對應 OWASP 2025 A05:Injection)

## 說明
「賀卡產生器」把使用者輸入的名字**直接串進模板字串後 render**(`render_template_string`),
形成伺服器端模板注入。可從 `{{7*7}}` 探測,一路到遠端指令執行(RCE)。

## 目標
利用 SSTI 執行系統指令,讀取伺服器上的 `/flag.txt`。

## 部署
```bash
docker compose up -d --build      # 或 docker-compose up -d --build
# 造訪 http://127.0.0.1:8094
```

## 提示
- 先在名字欄送 `{{7*7}}`,看是否被運算成 49。
- `{{config}}` 會洩漏 Flask 設定(內含誘餌)。
- 真正的 flag 需經 RCE 讀 `/flag.txt`。

## 版權
CSU OWASP Top 10 2025 教育訓練
