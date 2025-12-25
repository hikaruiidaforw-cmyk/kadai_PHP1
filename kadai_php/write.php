<?php
// 変数を受け取る（未定義エラーを防ぐためのチェック付き）
$name    = isset($_POST['name']) ? $_POST['name'] : '';
$email   = isset($_POST['email']) ? $_POST['email'] : '';
$phone   = isset($_POST['phone']) ? $_POST['phone'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';

// 必須項目チェック（名前が入っていればOKとする場合）
if (!empty($name)) {
    // 日時取得
    $date = date('Y-m-d H:i:s');
    
    // 保存データを作成（ / 区切り）
    // 末尾に改行コードを追加
    $data = $date . " / " . $name . " / " . $email . " / " . $phone . " / " . $address . "\n";
    
    // dataディレクトリの確認と作成
    if (!file_exists('data')) {
        mkdir('data', 0777, true);
    }
    
    // ファイルに書き込み
    file_put_contents('data/data.txt', $data, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>書き込み完了</title>
    <style>
        /* input.php と共通のデザイン */
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        h1 {
            color: #4a90e2;
            font-size: 24px;
            margin-bottom: 10px;
        }

        h2 {
            font-size: 14px;
            color: #777;
            font-weight: normal;
            margin-bottom: 30px;
        }

        ul {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        a {
            text-decoration: none;
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.3s;
        }

        a.btn-check {
            background-color: #2ecc71;
            color: white;
        }
        a.btn-check:hover {
            background-color: #27ae60;
        }

        a.btn-back {
            background-color: #95a5a6;
            color: white;
        }
        a.btn-back:hover {
            background-color: #7f8c8d;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>登録完了
        </h1>
        <h2>登録が完了しました。</h2>

        <ul>
            <li><a href="read.php" class="btn-check">データを確認する</a></li>
            <li><a href="index.php" class="btn-back">入力に戻る</a></li>
        </ul>
    </div>
</body>

</html>