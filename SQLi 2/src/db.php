<?php
// 初始化 SQLite 資料庫(第一次存取時建立)
function get_db() {
    @include __DIR__ . '/flag_config.php';   // $SECRET_FLAG
    $path = __DIR__ . '/data/news.db';
    $init = !file_exists($path);
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
    if ($init) {
        $db->exec("CREATE TABLE news (id INTEGER PRIMARY KEY, title TEXT, content TEXT)");
        $db->exec("INSERT INTO news (id,title,content) VALUES
            (1,'公司公告','歡迎使用本新聞系統'),
            (2,'產品更新','我們發布了新版本'),
            (3,'徵才資訊','誠徵資安工程師')");
        $db->exec("CREATE TABLE secret (id INTEGER PRIMARY KEY, flag TEXT)");
        $flag = isset($SECRET_FLAG) ? $SECRET_FLAG : 'CTFTraining{test}';
        $stmt = $db->prepare("INSERT INTO secret (id, flag) VALUES (1, ?)");
        $stmt->execute([$flag]);
    }
    return $db;
}
