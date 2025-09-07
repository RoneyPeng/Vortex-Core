<?php
require_once('model/CheckoutModel.php');

class CheckoutController {
    private $checkoutModel;
    public function __construct()
    {
        $this->checkoutModel = new CheckoutModel();
    }

    // Hiển thị trang đặt hàng (GET)
    public function renderCheckout() {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = $this->checkoutModel->getCartItems($cart);

        // Tính subtotal và shipping_fee nếu cần
        $subtotal = 0;
        foreach ($cartItems as $p) {
            $gia = (isset($p['GiaKhuyenMai']) && $p['GiaKhuyenMai'] > 0) ? $p['GiaKhuyenMai'] : $p['GiaGoc'];
            $subtotal += $gia * $p['quantity'];
        }
        $shipping_fee = ($subtotal > 1000000) ? 0 : 30000;

        require('views/checkout.php');
    }

    // Xử lý lưu đơn hàng (POST)
    public function addBill($data) {
        // Lấy lại giỏ hàng và tính tổng cộng
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = $this->checkoutModel->getCartItems($cart);

        $subtotal = 0;
        foreach ($cartItems as $p) {
            $gia = (isset($p['GiaKhuyenMai']) && $p['GiaKhuyenMai'] > 0) ? $p['GiaKhuyenMai'] : $p['GiaGoc'];
            $subtotal += $gia * $p['quantity'];
        }
        $shipping_fee = ($subtotal > 1000000) ? 0 : 30000;
        $data['TongTien'] = $subtotal + $shipping_fee;
        $data['TrangThai'] = isset($data['TrangThai']) ? $data['TrangThai'] : 1;
        $data['MaPTTT'] = isset($_POST['MaPTTT']) ? (int)$_POST['MaPTTT'] : 1;
        $data['MaPTVC'] = isset($_POST['MaPTVC']) ? (int)$_POST['MaPTVC'] : 1;

        // Kết hợp địa chỉ
        $fullAddress = $data['address'];
        if (!empty($data['apartment'])) {
            $fullAddress .= ', ' . $data['apartment'];
        }
        $fullAddress .= ', ' . $data['city'];
        $data['address'] = $fullAddress;

        $cart = $_SESSION['cart'] ?? [];
        $cartItems = $this->checkoutModel->getCartItems($cart);
        $data['cartItems'] = $cartItems;
        $this->checkoutModel->addBill($data);

        unset($_SESSION['cart']); // Xóa giỏ hàng

        if ($data['TrangThai'] == 1) {
            header("Location: index.php?page=checkout_success");
        } else {
            header("Location: index.php?page=checkout_fail");
        }
        exit;
    }
}