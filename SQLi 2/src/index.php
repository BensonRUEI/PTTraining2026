<?php require __DIR__ . '/db.php'; $db = get_db(); ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>新聞系統</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:30px}.container{max-width:640px}</style></head>
<body><div class="container">
<h2 class="mb-4">📰 新聞系統</h2>
<ul class="list-group">
<?php foreach ($db->query("SELECT id,title FROM news ORDER BY id") as $r): ?>
  <li class="list-group-item"><a href="news.php?id=<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['title']); ?></a></li>
<?php endforeach; ?>
</ul>
</div></body></html>
