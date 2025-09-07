<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập - VortexCore</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #fff;
            color: #333;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 10%;
            gap: 40px;
        }

        .left img {
            width: 400px;
            max-width: 100%;
        }

        .right {
            max-width: 400px;
            width: 100%;
        }

        .right h2 {
            margin-bottom: 10px;
        }

        .right p {
            font-size: 14px;
            margin-bottom: 25px;
            color: #777;
        }

        form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-bottom: 1px solid #ccc;
            outline: none;
            background: transparent;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #e63946;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .actions {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .actions a {
            color: #e63946;
            text-decoration: none;
        }

        .actions a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="left">
        <img src="https://img.freepik.com/free-vector/mobile-login-concept-illustration_114360-135.jpg" alt="shopping illustration">
        </div>
        <div class="right">
            <h2>Đăng Nhập</h2>
            <p>Nhập Vào Bên Dưới</p>
            <form action="controller/xuly_dangnhap.php" method="post">
                <input type="text" name="Email" placeholder="Email or Số Điện Thoại" required>
                <input type="password" name="Pass" placeholder="Mật khẩu" required>
                <button type="submit" class="btn-login">Đăng Nhập</button>
            </form>
            <div class="actions">
                <span></span>
                <a href="#">Quên Mật Khẩu?</a>
            </div>
        </div>
    </main>
</body>
</html>
