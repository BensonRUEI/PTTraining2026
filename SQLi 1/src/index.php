<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>SQLi 範例</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 20px;
        }
        .container {
            width: 500px;
            margin: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">使用者查詢</h2>
        <form action="search.php" method="post" class="form-horizontal">
            <div class="form-group">
                <label for="username" class="control-label">用戶名:</label>
                <input type="text" id="username" name="username" class="form-control">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">查詢</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>