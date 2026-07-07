#!/bin/sh
# 一鍵啟動所有教學靶機(POSIX sh 相容;sh/bash/./ 皆可執行)。
# 放在「含 9 個靶機資料夾」的目錄下執行。
set -e

# 1) 選擇 compose 指令:優先 docker-compose,其次 docker compose(v2)
if command -v docker-compose >/dev/null 2>&1; then
  DC="docker-compose"
elif docker compose version >/dev/null 2>&1; then
  DC="docker compose"
else
  echo "[!] 找不到 docker-compose 或 docker compose,請先安裝(見 環境架設教學.md)"
  exit 1
fi

# 2) 檢查 Docker 存取權限;不足時自動改用 sudo,並提示永久修正
SUDO=""
if ! docker info >/dev/null 2>&1; then
  echo "[!] 目前使用者無法直接存取 Docker(權限不足)。"
  echo "    永久修正: sudo usermod -aG docker \$USER  然後登出再登入(或執行 newgrp docker)"
  echo "    本次先改用 sudo 執行 ..."
  SUDO="sudo"
  if ! $SUDO docker info >/dev/null 2>&1; then
    echo "[!] 以 sudo 仍無法連線 Docker daemon。請確認服務已啟動: sudo systemctl start docker"
    exit 1
  fi
fi
echo "[*] 使用 compose 指令: $SUDO $DC"

# 3) 逐一啟動「含 docker-compose.yml」的靶機資料夾(glob 可正確處理含空白的名稱)
for d in */; do
  [ -f "$d/docker-compose.yml" ] || continue
  name=$(printf '%s' "$d" | sed 's:/*$::')
  echo "==> 啟動 $name"
  ( cd "$d" && $SUDO $DC up -d --build )
done

echo
echo "[*] 完成。目前執行中的靶機容器:"
$SUDO docker ps --format 'table {{.Names}}\t{{.Ports}}'
cat <<'PORTS'

埠對照:
  SQLi 1 8085 | SQLi 2 8086 | CMDi 1 8087 | XSS 1 8088 | SSTI 1 8094
  AccessControl 1 8089 | SSRF 1 8090 | Misconfig 1 8091 | GIT Leak 1 8095
  Auth 1 8092 | JWT 1 8096 | Upload 1 8093
PORTS
