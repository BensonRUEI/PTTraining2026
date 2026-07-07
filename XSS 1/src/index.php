<?php
// 留言板:使用 SQLite 儲存留言
$db = new PDO('sqlite:' . __DIR__ . '/data/board.db');
$db->exec("CREATE TABLE IF NOT EXISTS msg (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, body TEXT)");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['body'])) {
    // 【漏洞】留言內容未經編碼即儲存,之後輸出時直接渲染 => Stored XSS
    $stmt = $db->prepare("INSERT INTO msg (name, body) VALUES (?, ?)");
    $stmt->execute([$_POST['name'] ?? 'anon', $_POST['body']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>留言板 Guestbook</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>body{padding-top:24px}.container{max-width:680px}.msg{border-bottom:1px solid #eee;padding:8px 0}</style>
</head>
<body>
<div class="container">
    <h2>💬 公開留言板</h2>
    <p class="text-muted">留下你的留言,管理員會定期上線查看。</p>

    <!-- 反射型 XSS:搜尋關鍵字直接輸出 -->
    <form method="get" class="form-inline mb-3">
        <input type="text" name="q" class="form-control mr-2" placeholder="搜尋留言">
        <button class="btn btn-outline-secondary">搜尋</button>
    </form>
    <?php if (isset($_GET['q'])): ?>
        <!-- 【漏洞】搜尋字串未編碼即輸出 => Reflected XSS -->
        <div class="alert alert-info">你搜尋的是:<?php echo $_GET['q']; ?></div>
    <?php endif; ?>

    <form method="post" class="mb-4">
        <input type="text" name="name" class="form-control mb-2" placeholder="暱稱">
        <textarea name="body" class="form-control mb-2" placeholder="留言內容"></textarea>
        <button class="btn btn-primary">送出留言</button>
    </form>

    <h5>最新留言</h5>
    <?php
    foreach ($db->query("SELECT name, body FROM msg ORDER BY id DESC LIMIT 30") as $row) {
        // 【漏洞】留言直接輸出,未做 HTML 編碼 => Stored XSS
        echo '<div class="msg"><b>' . $row['name'] . '</b><br>' . $row['body'] . '</div>';
    }
    ?>
    <hr>
    <small class="text-muted">管理員入口:<a href="admin.php">admin.php</a>(需管理員權限)</small>
</div>
</body>
</html>
