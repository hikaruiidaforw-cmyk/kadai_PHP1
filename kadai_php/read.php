<?php
// ファイルを変数に格納
$filename = 'data/data.txt';

// 配列の初期化
$lines = [];

// ファイルが存在するか確認し、データを読み込む
if (file_exists($filename)) {
    // file関数でファイルの内容を1行ずつ配列に読み込む
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    // 配列を逆順にする（新しいデータを上に表示するため）
    $lines = array_reverse($lines);
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>データ一覧</title>
    <style>
        
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: flex-start; 
            min-height: 100vh;
            margin: 0;
            padding: 40px 20px; 
            box-sizing: border-box;
        }

     
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 1000px;
            overflow-x: auto; 
        }

        h1 {
            font-size: 24px;
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            min-width: 600px; 
        }

      
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

       
        th {
            background-color: #4a90e2;
            color: white;
            font-weight: bold;
            white-space: nowrap; 
        }

      
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

       
        tr:hover {
            background-color: #f1f1f1;
        }

 
        .btn-wrapper {
            text-align: center;
            margin-top: 20px;
        }

        a.btn-back {
            text-decoration: none;
            background-color: #95a5a6;
            color: white;
            padding: 10px 30px;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.3s;
            display: inline-block;
        }

        a.btn-back:hover {
            background-color: #7f8c8d;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>受信データ一覧</h1>

        <?php if (count($lines) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>日時</th>
                        <th>名前</th>
                        <th>Email</th>
                        <th>電話番号</th>
                        <th>住所</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($lines as $line) {
 
                        $cols = explode(" / ", $line);
                        
                        // htmlspecialcharsでXSS対策（セキュリティ）
                        $date    = htmlspecialchars($cols[0]);
                        $name    = htmlspecialchars($cols[1]);
                        $email   = htmlspecialchars($cols[2]);
                        $phone   = htmlspecialchars($cols[3]);
                        $address = htmlspecialchars($cols[4]);
                        
                        echo "<tr>";
                        echo "<td>{$date}</td>";
                        echo "<td>{$name}</td>";
                        echo "<td>{$email}</td>";
                        echo "<td>{$phone}</td>";
                        echo "<td>{$address}</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center;">まだデータがありません。</p>
        <?php endif; ?>

        <div class="btn-wrapper">
            <a href="index.php" class="btn-back">入力画面に戻る</a>
        </div>
    </div>
</body>

</html>