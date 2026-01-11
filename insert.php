<?php
// エラーを画面に表示させる設定（デバッグ用）
ini_set("display_errors", 1);
error_reporting(E_ALL);

// 1. POSTデータ取得（空の場合はnullを入れるなどの安全策）
$place   = isset($_POST["place"])   ? $_POST["place"]   : "";
$day = (isset($_POST["day"]) && $_POST["day"] !== "") ? $_POST["day"] : date("Y-m-d");
$weather = isset($_POST["weather"]) ? $_POST["weather"] : "";
$score   = isset($_POST["score"])   ? $_POST["score"]   : 0;
$memo    = isset($_POST["memo"])    ? $_POST["memo"]    : "";

// 2. DB接続(ローカル)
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




// 3. SQL作成（テーブル名：gs_db_kadai_ques）
$sql = "INSERT INTO gs_db_kadai_ques(id, place, day, weather, score, memo) 
        VALUES(NULL, :place, :day, :weather, :score, :memo)";
$stmt = $pdo->prepare($sql);

// 4. バインド変数
$stmt->bindValue(':place',   $place,   PDO::PARAM_STR);
$stmt->bindValue(':day', $day, PDO::PARAM_STR);
$stmt->bindValue(':weather', $weather, PDO::PARAM_STR);
$stmt->bindValue(':score',   (int)$score, PDO::PARAM_INT); // 強制的に数値型に変換
$stmt->bindValue(':memo',    $memo,    PDO::PARAM_STR);

// 5. 実行
try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    exit('SQLError:' . $e->getMessage());
}

// 6. 終了処理
header("Location: index.php");
exit();
?>