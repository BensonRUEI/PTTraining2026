<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>網路連線檢測工具</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>body{padding-top:30px}.container{max-width:640px}pre{background:#111;color:#0f0;padding:12px;border-radius:6px}</style>
</head>
<body>
<div class="container">
    <h2 class="mb-4">🛰️ 網路連線檢測工具 (Ping Tool)</h2>
    <p class="text-muted">輸入 IP 或網域,系統會幫你 ping 一次確認連線狀態。</p>
    <form method="get" class="form-inline mb-3">
        <input type="text" name="ip" class="form-control mr-2" style="width:70%"
               placeholder="例如 127.0.0.1" value="<?php echo isset($_GET['ip'])?htmlspecialchars($_GET['ip']):''; ?>">
        <button type="submit" class="btn btn-primary">檢測</button>
    </form>

<?php
if (isset($_GET['ip']) && $_GET['ip'] !== '') {
    // 【漏洞】直接把使用者輸入串進 shell 指令,未做任何過濾
    $ip = $_GET['ip'];
    $cmd = "ping -c 1 " . $ip;
    echo "<p><b>執行指令:</b> <code>" . htmlspecialchars($cmd) . "</code></p>";
    $output = shell_exec($cmd . " 2>&1");
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
}
?>
    <hr>
    <small class="text-muted">Server: PHP <?php echo phpversion(); ?></small>
</div>
</body>
</html>
