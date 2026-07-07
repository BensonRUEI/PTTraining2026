<?php
session_start();
@include __DIR__ . '/flag_config.php';   // $SECRET_FLAG
if (!isset($_SESSION['uid'])) { header('Location: index.php'); exit; }

// 使用者資料表(admin 的 secret 欄位藏著 flag)
$profiles = [
    1 => ['name' => 'admin', 'role' => 'administrator', 'email' => 'admin@corp.local', 'secret' => $SECRET_FLAG ?? 'CTFTraining{test}'],
    2 => ['name' => 'guest', 'role' => 'user',          'email' => 'guest@corp.local', 'secret' => '(無)'],
];

// 【漏洞】直接用網址參數 id 取資料,未驗證是否為本人 => IDOR / 水平+垂直越權
$id = isset($_GET['id']) ? (int)$_GET['id'] : $_SESSION['uid'];
$p = $profiles[$id] ?? null;
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>個人資料</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:40px}.container{max-width:520px}</style></head>
<body><div class="container">
<h2 class="mb-4">👤 個人資料 (id=<?php echo $id; ?>)</h2>
<p class="text-muted">目前登入者:<?php echo htmlspecialchars($_SESSION['name']); ?>(uid=<?php echo $_SESSION['uid']; ?>)</p>
<?php if ($p): ?>
<table class="table table-bordered">
<tr><th>姓名</th><td><?php echo htmlspecialchars($p['name']); ?></td></tr>
<tr><th>角色</th><td><?php echo htmlspecialchars($p['role']); ?></td></tr>
<tr><th>Email</th><td><?php echo htmlspecialchars($p['email']); ?></td></tr>
<tr><th>機密備註</th><td><?php echo htmlspecialchars($p['secret']); ?></td></tr>
</table>
<?php else: ?>
<div class="alert alert-warning">查無此使用者。</div>
<?php endif; ?>
<a href="profile.php?id=<?php echo $_SESSION['uid']; ?>" class="btn btn-sm btn-outline-secondary">回我的資料</a>
</div></body></html>
