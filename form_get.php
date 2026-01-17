<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form Tim Kiem - GET</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #74ebd5, #9face6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4a6cf7;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #3a5be0;
        }

        .result {
            margin-top: 20px;
            padding: 10px;
            background: #f1f5ff;
            border-radius: 6px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>🔍 Tìm kiếm</h2>

    <form method="GET">
        <input type="text" name="keyword" placeholder="Nhập từ khóa cần tìm" 
               value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
        <button type="submit">Tìm kiếm</button>
    </form>

    <?php
    if (isset($_GET['keyword']) && $_GET['keyword'] != "") {
        echo "<div class='result'>
                Bạn đang tìm kiếm từ khóa: <b>" . htmlspecialchars($_GET['keyword']) . "</b>
              </div>";
    }
    ?>
</div>

</body>
</html>
