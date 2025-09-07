<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "vortexcore");
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$email = $_POST['Email'] ?? '';
$pass = $_POST['Pass'] ?? '';

$sql = "SELECT * FROM khachhang WHERE Email = ? AND Pass = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $pass);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['user'] = [
        'id' => $user['MaKhachHang'],
        'name' => $user['TenKhachHang'],
        'email' => $user['Email']
    ];

    if ($user['Email'] === 'admin@gmail.com' && $user['Pass'] === '123') {
        header("Location: ../../admin/index.php");
        exit();
    } else {
        header("Location: ../index.php");
        exit();
    }
} else {
    echo "<script>alert('Email hoặc mật khẩu không đúng!'); history.back();</script>";
}

$conn->close();
