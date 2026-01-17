<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form Dang Ky - POST</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #ffecd2, #fcb69f);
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

        input {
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
            background: #ff7a18;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #e96b10;
        }

        .result {
            margin-top: 15px;
            padding: 10px;
            background: #fff3e6;
            border-radius: 6px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>📝 Đăng ký</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Nhập tên" required>
        <input type="password" name="password" placeholder="Nhập mật khẩu" required>
        <button type="submit">Đăng ký</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        echo "<div class='result'>Đã nhận thông tin của <b>" . htmlspecialchars($name) . "</b></div>";
    }
    ?>
</div>

</body>
</html>
