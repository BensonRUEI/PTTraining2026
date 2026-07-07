<?php
$content = null; $used = null;
if (isset($_GET['url']) && $_GET['url'] !== '') {
    $url = $_GET['url'];
    $used = $url;
    // 【漏洞】伺服器端直接抓取使用者提供的 URL,未限制目標 => SSRF
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS | CURLPROTO_FILE);
    $content = curl_exec($ch);
    if ($content === false) $content = 'Error: ' . curl_error($ch);
    curl_close($ch);
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>網址預覽工具</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:24px}.container{max-width:720px}pre{background:#111;color:#ddd;padding:12px;border-radius:6px;white-space:pre-wrap}</style></head>
<body><div class="container">
<h2>🌐 網址預覽工具 (URL Preview)</h2>
<p class="text-muted">輸入網址,由我們的伺服器代為抓取內容並預覽(避免你的 IP 曝光)。</p>
<form method="get" class="form-inline mb-3">
  <input class="form-control mr-2" name="url" style="width:75%" placeholder="https://example.com" value="<?php echo isset($_GET['url'])?htmlspecialchars($_GET['url']):''; ?>">
  <button class="btn btn-primary">預覽</button>
</form>
<?php if ($used !== null): ?>
<p><b>已抓取:</b> <code><?php echo htmlspecialchars($used); ?></code></p>
<pre><?php echo htmlspecialchars(substr($content,0,4000)); ?></pre>
<?php endif; ?>
<hr><small class="text-muted">內部管理 API 僅供伺服器本機呼叫:<code>/internal.php</code></small>
</div></body></html>
