<?php
session_start();
@include __DIR__ . '/flag_config.php';   // $DASH_FLAG
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>管理後台</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:40px}.container{max-width:560px}</style></head>
<body><div class="container">
<h2>✅ 歡迎回來,<?php echo htmlspecialchars($_SESSION['user']); ?></h2>
<p>你已成功登入管理後台。</p>
<div class="alert alert-success">FLAG:<?php echo htmlspecialchars($DASH_FLAG ?? 'CTFTraining{test}'); ?></div>
</div></body></html>
