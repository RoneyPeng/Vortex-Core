<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "vortexcore");
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$ten = $_POST['TenKhachHang'] ?? '';
$email = $_POST['Email'] ?? '';
$pass = $_POST['Pass'] ?? '';
$sdt = $_POST['SDT'] ?? '';
$trangthai = 1;

// Lưu mật khẩu dạng thô (KHÔNG khuyến khích)
$sql = "INSERT INTO khachhang (TenKhachHang, Email, Pass, SDT, TrangThai) 
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $ten, $email, $pass, $sdt, $trangthai);

if ($stmt->execute()) {
    $_SESSION['user'] = [
        'id' => $stmt->insert_id,
        'name' => $ten,
        'email' => $email
    ];
    echo "<script>alert('Đăng ký thành công!'); location.href='../index.php';</script>";
} else {
    echo "Lỗi: " . $stmt->error;
}

$conn->close();
