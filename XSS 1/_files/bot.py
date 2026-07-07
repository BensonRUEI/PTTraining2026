#!/usr/bin/env python3
"""
容器內的「管理員機器人」。每隔數秒以無頭瀏覽器(從 127.0.0.1)造訪留言板。
它會先開 admin.php 取得含 flag 的 cookie,再瀏覽留言板;
若留言中含竊 cookie 的 XSS payload,payload 會在機器人瀏覽器執行,
把 flag cookie 送到攻擊者(你的 Kali)監聽端。
"""
import time
from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.chrome.service import Service

BASE = "http://127.0.0.1"

def make_driver():
    o = Options()
    o.add_argument("--headless=new")
    o.add_argument("--no-sandbox")
    o.add_argument("--disable-dev-shm-usage")
    o.add_argument("--disable-gpu")
    o.binary_location = "/usr/bin/chromium"
    return webdriver.Chrome(service=Service("/usr/bin/chromedriver"), options=o)

print("[bot] 管理員機器人啟動,每 15 秒巡邏一次留言板", flush=True)
while True:
    d = None
    try:
        d = make_driver()
        d.set_page_load_timeout(25)
        d.get(BASE + "/admin.php")   # 取得 flag cookie 並轉址回留言板
        time.sleep(1)
        d.get(BASE + "/index.php")   # 渲染留言板 -> 觸發 Stored XSS
        time.sleep(4)
        print("[bot] 已巡邏一次", flush=True)
    except Exception as e:
        print("[bot] error:", e, flush=True)
    finally:
        if d is not None:
            try:
                d.quit()
            except Exception:
                pass
    time.sleep(15)
