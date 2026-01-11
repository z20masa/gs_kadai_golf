
<?php

$db_name = '';    // データベース名
$db_host = '';   // DBホスト
$db_id   = '';    // ユーザー名(さくらサーバはDB名と同一)
$db_pw   = '';    // パスワードxamppはパスワード無し

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golf Document</title>
     <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div>登録画面</div>
                
    <div><a href="select.php">ラウンド一覧</a></div>
            
    <form method="post" action="insert.php" >
    
    <div class="form-group">
            場所：<input type="place" name="place" class="form-input" placeholder="例：ゴルフ場名"><br>
            日付：<input type="date" name="day" class="form-input" placeholder="例：日付"><br>
            天気：<input type="weather" name="weather" class="form-input" placeholder="例：晴れ"><br>
            スコア：<input type="score" name="score" class="form-input" placeholder="グロススコア"><br>
            備考：<textarea name="memo" class="form-textarea" placeholder="感想を記入してください"></textarea>
        <button type="submit" class="submit-btn">登録</button>
    </div>
    </form>
</body>
</html>