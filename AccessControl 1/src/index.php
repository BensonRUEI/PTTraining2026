<?php
session_start();
if (isset($_POST['username'])) {
    // 弱化的登入:只要帳密符合即登入。一般使用者為 guest。
    $users = ['guest' => 'guest'];
    $u = $_POST['username']; $p = $_POST['password'] ?? '';
    if (isset($users[$u]) && $users[$u] === $p) {
        // guest 的內部使用者 id 為 2(admin 為 1)
        $_SESSION['uid'] = 2; $_SESSION['name'] = 'guest';
        header('Location: profile.php?id=2'); exit;
    } else { $err = '帳號或密碼錯誤'; }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>會員系統</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:40px}.container{max-width:420px}</style></head>
<body><div class="container">
<h2 class="mb-4">🔐 會員系統登入</h2>
<?php if(!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
<form method="post">
  <input class="form-control mb-2" name="username" placeholder="帳號 (試試 guest)">
  <input class="form-control mb-2" type="password" name="password" placeholder="密碼 (試試 guest)">
  <button class="btn btn-primary btn-block">登入</button>
</form>
</div></body></html>
