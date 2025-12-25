<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アンケート入力</title>
    <style>

        body {
            font-family: 'Helvetica Neue', Arial, 'Hiragino Kaku Gothic ProN', 'Hiragino Sans', sans-serif;
            background-color: #f4f7f6;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; 
            margin: 0;
            padding: 20px; 
            box-sizing: border-box;
        }

        .container {
            background-color: #e5ebf1ff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px; 
        }

        h1 {
            font-size: 24px;
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus {
            border-color: #4a90e2;
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.2);
        }

    
        input[type="submit"] {
            width: 100%;
            background-color: #4a90e2;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #357abd;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>お客様情報入力</h1>
        <form action="write.php" method="post">
            
            <label for="name">お名前</label>
            <input type="text" name="name" id="name" placeholder="例：山田 太郎">

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="例：test@example.com">

            <label for="phone">電話番号</label>
            <input type="tel" name="phone" id="phone" placeholder="例：090-1234-5678">

            <label for="address">住所</label>
            <input type="text" name="address" id="address" placeholder="例：東京都渋谷区...">

            <input type="submit" value="送信する">
        </form>
    </div>
</body>

</html>