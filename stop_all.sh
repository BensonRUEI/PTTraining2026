#!/bin/sh
# 停止並移除所有教學靶機容器(POSIX sh 相容)。
if command -v docker-compose >/dev/null 2>&1; then
  DC="docker-compose"
elif docker compose version >/dev/null 2>&1; then
  DC="docker compose"
else
  echo "[!] 找不到 docker-compose 或 docker compose"
  exit 1
fi

SUDO=""
if ! docker info >/dev/null 2>&1; then
  SUDO="sudo"
fi
echo "[*] 使用 compose 指令: $SUDO $DC"

for d in */; do
  [ -f "$d/docker-compose.yml" ] || continue
  name=$(printf '%s' "$d" | sed 's:/*$::')
  echo "==> 停止 $name"
  ( cd "$d" && $SUDO $DC down )
done
echo "[*] 全部停止完成。"
