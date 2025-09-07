<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Xoá toàn bộ session
session_unset();
session_destroy();

// Quay về trang chủ
header("Location: ../index.php");
exit();
?>