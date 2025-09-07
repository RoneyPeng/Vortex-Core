<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký - VortexCore</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #fff;
            color: #333;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            border-bottom: 1px solid #ddd;
            background: #fff;
        }

        .logo {
            font-weight: bold;
            font-size: 20px;
        }

        .navbar nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
        }

        .search-cart input {
            padding: 5px;
            margin-right: 10px;
        }

        .icon {
            margin-left: 10px;
            cursor: pointer;
            font-size: 20px;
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
            margin-bottom: 20px;
        }

        form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn-main {
            width: 100%;
            padding: 12px;
            background-color: #e63946;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-google {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            cursor: pointer;
        }

        .right p {
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="left">
        <img src="https://img.freepik.com/free-vector/mobile-login-concept-illustration_114360-135.jpg" alt="shopping illustration">
        </div>
        <div class="right">
            <h2>Tạo Tài Khoản</h2>
            <form action="controller/xuly_dangky.php" method="post">
                <input type="text" name="TenKhachHang" placeholder="Tên khách hàng" required>
                <input type="email" name="Email" placeholder="Email" required>
                <input type="password" name="Pass" placeholder="Mật khẩu" required>
                <input type="text" name="SDT" placeholder="Số điện thoại">
                <button type="submit" class="btn-main">Tạo Tài Khoản</button>
            </form>
            <button class="btn-google">Đăng ký với Google</button>
            <p>Đã có tài khoản? <a href="?page=login">Đăng nhập</a></p>
        </div>
    </main>
</body>
</html>
