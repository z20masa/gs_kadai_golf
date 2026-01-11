<?php

function h($str){
    return htmlspecialchars($str,ENT_QUOTES);
}


$db_name = '';    // データベース名
$db_host = '';   // DBホスト
$db_id   = '';    // ユーザー名(さくらサーバはDB名と同一)
$db_pw   = '';     // パスワードxamppはパスワード無し



//1.  DB接続します（ローカル）
// try {
//     $pdo = new PDO('mysql:dbname=gs_db_kadai_01;charset=utf8;host=localhost', 'root', '');
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     exit('DBConnectError:' . $e->getMessage());
// }

try {
    $pdo = new PDO('mysql:dbname=' . $db_name . ';host=' . $db_host . ';charset=utf8', $db_id, $db_pw);
    } catch (PDOException $e) {
        exit('DBConnectError' . $e->getMessage());
}





//２．データ取得SQL作成
$stmt = $pdo->prepare("SELECT * FROM gs_db_kadai_ques");
$status = $stmt->execute();

//３．データ表示
$view="";
if ($status==false) {
    //execute（SQL実行時にエラーがある場合）
  $error = $stmt->errorInfo();
  exit("ErrorQuery:".$error[2]);

}else{
    while( $result = $stmt->fetch(PDO::FETCH_ASSOC)){
        $view .= '<tr>';
        $view .= '<td>' . h($result['day'])     . '</td>';
        $view .= '<td>' . h($result['place'])   . '</td>';
        $view .= '<td>' . h($result['weather']) . '</td>';
        $view .= '<td class="score-cell">' . h($result['score']) . '</td>';
        $view .= '<td>' . h($result['memo'])    . '</td>';
        $view .= '</tr>';
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⛳️ラウンド履歴</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- 装飾要素 -->
    <div class="decoration"></div>
    <div class="decoration"></div>

    <!-- ヘッダー -->
    <header class="header">
        <div class="nav-container">
            <a href="#" class="logo">
                <i class="fas fa-chart-bar"></i>
                ⛳️ラウンド一覧
            </a>
            <a href="index.php" class="nav-link">
                <i class="fas fa-plus"></i>
                データ登録
            </a>
        </div>
    </header>

    <!-- メインコンテンツ -->
    <main class="main-container">
        <div class="content-card">
            <h1 class="page-title">⛳️ゴルフ プレー一覧</h1>
            <p class="page-subtitle">一覧</p>
            
        <div class="data-container">
            <?php if(empty($view)): ?>
                <div class="empty-state">
                     <i class="fas fa-inbox"></i>
                     <p>まだデータがありません</p>
                </div>
            <?php else: ?>
                <table class="styled-table">
                 <thead>
                 <tr>
                    <th>日付</th>
                    <th>場所</th>
                    <th>天気</th>
                    <th>スコア</th>
                    <th>メモ</th>
                </tr>
                </thead>
                <tbody>
                    <?= $view ?>
                </tbody>
                </table>
            <?php endif; ?>
        </div>
        </div>
    </main>
</body>

</html>