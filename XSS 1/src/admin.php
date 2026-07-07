<?php
// 管理員頁面 —— 只有「管理員本尊」(容器內的機器人,來源 127.0.0.1)能進。
// 一般攻擊者(你)從外部瀏覽器連進來會是 403,這是正常的:
// 你的目標不是自己進這頁,而是用 Stored XSS 偷走「機器人管理員」的 cookie。
@include __DIR__ . '/flag_config.php';   // 提供 $ADMIN_FLAG

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
$isAdmin = in_array($remote, ['127.0.0.1', '::1']);

if (!$isAdmin) {
    http_response_code(403);
    echo "<!doctype html><meta charset='utf-8'>";
    echo "<h3>403 Forbidden</h3>";
    echo "<p>此頁僅限管理員(本機)存取。你的來源:" . htmlspecialchars($remote) . "</p>";
    echo "<p>這是正常的 —— 你(攻擊者)本來就進不了 admin。</p>";
    echo "<p><b>正確玩法:</b>在留言板植入竊 cookie 的 XSS payload,";
    echo "容器內的「管理員機器人」每 15 秒會自動上線瀏覽留言板,";
    echo "你的 payload 就會在它的瀏覽器執行,把它的 flag cookie 送到你的監聽端。</p>";
    echo "<p>攻擊者監聽端請用 <code>host.docker.internal:8000</code>(容器可解析為你的 Kali 主機)。</p>";
    exit;
}

// 管理員(機器人)身分:把 flag 放進非 HttpOnly 的 cookie(可被 JS 讀取),再開啟留言板
setcookie('flag', $ADMIN_FLAG ?? 'CTFTraining{test}', 0, '/', '', false, false);
header('Location: index.php');
