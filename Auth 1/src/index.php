<?php
session_start();
// 弱認證:密碼為常見弱密碼,且無任何登入嘗試限制(no rate limiting)
$USERS = [
    'admin'   => 'sunshine',   // 弱密碼,存在於常見密碼字典中
    'service' => 'service',
];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if (!isset($USERS[$u])) {
        // 【漏洞】帳號列舉:帳號不存在與密碼錯誤給出不同訊息
        $msg = '使用者不存在';
    } elseif ($USERS[$u] === $p) {
        $_SESSION['user'] = $u;
        header('Location: dashboard.php'); exit;
    } else {
        $msg = '密碼錯誤';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>管理後台登入</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:40px}.container{max-width:400px}</style></head>
<body><div class="container">
<h2 class="mb-4">🔑 管理後台登入</h2>
<?php if($msg) echo '<div class="alert alert-danger">'.htmlspecialchars($msg).'</div>'; ?>
<form method="post">
  <input class="form-control mb-2" name="username" placeholder="帳號">
  <input class="form-control mb-2" type="password" name="password" placeholder="密碼">
  <button class="btn btn-primary btn-block">登入</button>
</form>
<small class="text-muted">系統管理員帳號:admin</small>
</div></body></html>
