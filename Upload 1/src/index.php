<?php
$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $f = $_FILES['avatar'];
    // 【漏洞】只檢查瀏覽器送來的 Content-Type(可偽造),未檢查副檔名與內容
    $allowed = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($f['type'], $allowed)) {
        $dest = 'uploads/' . basename($f['name']);   // 保留原始檔名(含副檔名)
        if (move_uploaded_file($f['tmp_name'], __DIR__ . '/' . $dest)) {
            $result = '<div class="alert alert-success">上傳成功!檔案位置:<a href="'.htmlspecialchars($dest).'">'.htmlspecialchars($dest).'</a></div>';
        } else {
            $result = '<div class="alert alert-danger">儲存失敗</div>';
        }
    } else {
        $result = '<div class="alert alert-danger">只允許上傳圖片(jpg/png/gif)!你的類型:'.htmlspecialchars($f['type']).'</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head><meta charset="UTF-8"><title>頭像上傳</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:40px}.container{max-width:520px}</style></head>
<body><div class="container">
<h2 class="mb-4">🖼️ 會員頭像上傳</h2>
<p class="text-muted">請上傳圖片(僅接受 jpg / png / gif)。</p>
<?php echo $result; ?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="avatar" class="form-control-file mb-3">
  <button class="btn btn-primary">上傳</button>
</form>
<hr><small class="text-muted">已上傳檔案目錄:<a href="uploads/">uploads/</a></small>
</div></body></html>
