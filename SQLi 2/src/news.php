<?php
require __DIR__ . '/db.php';
$db = get_db();
$id = isset($_GET['id']) ? $_GET['id'] : '1';

// 【漏洞】id 直接串接進 SQL(數字型注入),頁面只顯示「有/無此文章」=> Boolean-based Blind SQLi
$sql = "SELECT title, content FROM news WHERE id = $id";
$row = null;
$res = $db->query($sql);
if ($res) $row = $res->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>新聞內容</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:30px}.container{max-width:640px}</style></head>
<body><div class="container">
<?php if ($row): ?>
  <h3><?php echo htmlspecialchars($row['title']); ?></h3>
  <p><?php echo htmlspecialchars($row['content']); ?></p>
  <div class="badge badge-success">文章存在</div>
<?php else: ?>
  <div class="alert alert-warning">查無此文章。</div>
<?php endif; ?>
<a href="index.php" class="btn btn-sm btn-outline-secondary mt-3">回列表</a>
</div></body></html>
