<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #84fab0, #8fd3f4);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background: white;
            padding: 30px;
            width: 380px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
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
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        .success {
            margin-top: 15px;
            padding: 10px;
            background: #e6ffed;
            border-radius: 6px;
            color: #155724;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>➕ Thêm sinh viên</h2>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Họ tên" required>
        <input type="text" name="student_code" placeholder="Mã sinh viên" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Thêm mới</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include "db_connect.php";

        $fullname = $_POST['fullname'];
        $student_code = $_POST['student_code'];
        $email = $_POST['email'];

        $sql = "INSERT INTO students (fullname, student_code, email)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$fullname, $student_code, $email]);

        echo "<div class='success'>Thêm sinh viên thành công!</div>";
    }
    ?>
</div>

</body>
</html>
