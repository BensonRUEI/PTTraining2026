# PTTraining2026 Web 滲透實戰教育訓練 

## OWASP Top 10 : 2025 對照表

| 編號 | 分類 (英文) | 中文 | 2021→2025 變化 | 本課權重 |
|---|---|---|---|---|
| A01 | Broken Access Control | 存取控制失效 | 維持第 1;SSRF 併入本類 | ★★★ 實作 |
| A02 | Security Misconfiguration | 安全設定錯誤 | 由 #5 升至 #2 | ★★★ 實作 |
| A03 | Software Supply Chain Failures | 軟體供應鏈失效 | **新增** | ★★ 概念+示範 |
| A04 | Cryptographic Failures | 加密機制失效 | 由 #2 降至 #4 | ★★ 實作 |
| A05 | Injection | 注入 | 由 #3 降至 #5 | ★★★ 實作 |
| A06 | Insecure Design | 不安全設計 | 由 #4 降至 #6 | ★★ 概念 |
| A07 | Authentication Failures | 認證失效 | 維持 #7 | ★★★ 實作 |
| A08 | Software/Data Integrity Failures | 軟體與資料完整性失效 | 維持 #8 | ★ 概念 |
| A09 | Logging & Alerting Failures | 記錄與告警失效 | 維持 #9 | ★ 概念 |
| A10 | Mishandling of Exceptional Conditions | 例外情況處理不當 | **新增** | ★★ 概念 |

---

## 靶機清單

| 靶機資料夾 | 對應 OWASP | 埠 | 考點 |
|---|---|---|---|
| `SQLi 1`(既有) | A05 | 8085 | UNION-based SQLi |
| `SQLi 2` | A05 | 8086 | Blind SQLi / sqlmap |
| `CMDi 1` | A05 | 8087 | OS Command Injection |
| `XSS 1` | A05 | 8088 | 反射/儲存型 XSS |
| `AccessControl 1` | A01 | 8089 | IDOR 越權 |
| `SSRF 1` | A01 | 8090 | SSRF 探測內網 |
| `Misconfig 1` | A02 | 8091 | 設定錯誤/檔案外洩 |
| `Auth 1` | A07 | 8092 | 暴力破解/弱認證 |
| `Upload 1` | 檔案上傳 | 8093 | Webshell 上傳 |
| `SSTI 1` | A05 | 8094 | 模板注入 → RCE(Flask/Jinja2) |
| `GIT Leak 1` | A02 | 8095 | .git 外洩 → 還原歷史挖密碼 |
| `JWT 1` | A07 | 8096 | JWT 弱金鑰 → 偽造 admin |

---

## 每題組教學結構
1. **概念(Concept)** — 弱點是什麼、為何危險、真實稽核案例
2. **原理(Principle)** — 程式碼層級成因、資料流、信任邊界
3. **工具介紹(Tool Intro)** — 本關會用到的工具:它是什麼、什麼時候用
4. **操作教學(Tool How-to)** — 工具核心語法與關鍵參數(先在中性範例熟悉)
5. **LAB(挑戰任務)** — 靶機目標 + 提示(兩版皆有,flag 隱藏)
6. **LAB 題解(Solution)** — 完整解題步驟與指令(**僅題解版**;無題解版無此項)
7. **練習 / 防禦(Exercise / Defense)** — 延伸挑戰與開發者修補建議

> 每台靶機都走「工具介紹 → 操作教學 → LAB → LAB題解」完整四段。
> 
---

## 環境架設（課程開始前 / 附獨立手冊）

從一台**全新乾淨的 Kali 2026.2**(VMware 映像,預設帳密 `kali/kali`)開始:

1. **系統更新** — `apt update && full-upgrade`,改預設密碼
2. **安裝 Docker** — `docker.io` + `docker-compose`,加入 docker 群組,`hello-world` 驗證
3. **安裝滲透工具** — `kali-linux-default`、nmap/sqlmap/hydra/hashcat/john/crunch/ffuf/dirb、seclists、解壓 rockyou、git-dumper
4. **部署靶機** — 複製 12 個靶機資料夾,`./start_all.sh` 一鍵啟動,`docker ps` 驗證

> 詳見獨立手冊 **`環境架設教學.md`**(可直接複製貼上)與 **`start_all.sh` / `stop_all.sh`** 腳本。

