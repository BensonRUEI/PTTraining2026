<?php
$servername = "localhost"; // 使用 Docker Compose 中定义的服务名
$username = "root";
$password = "root";
$dbname = "mydatabase";
// 建立连接
$conn = new mysqli($servername, $username, $password, $dbname);

// 檢查連接
if ($conn->connect_error) {
    die("連接失敗: " . $conn->connect_error);
}

// 從表單獲取用戶名
$user = $_POST['username'];

// 構建並執行 SQL 查詢
$sql = "SELECT * FROM users WHERE username = '$user'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // 輸出資料
    while($row = $result->fetch_assoc()) {
        echo "id: " . $row["id"]. " - Name: " . $row["username"]. " " . $row["email"]. "<br>";
    }
} else {
    echo $conn->error;
}
$conn->close();
?>