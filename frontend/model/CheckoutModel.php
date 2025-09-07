<?php
require_once('Database.php');

class CheckoutModel {
    public function getCartItems($cart) {
        $cartItems = [];
        if (!empty($cart)) {
            $ids = array_keys($cart);
            $ids_str = implode(',', array_map('intval', $ids));
            $sql = "SELECT * FROM sanpham WHERE ID IN ($ids_str)";
            $result = Database::getInstance()->getAll($sql);
            foreach ($result as $row) {
                // Nếu $cart[$row['ID']] là mảng thì lấy quantity, nếu không thì lấy trực tiếp
                $row['quantity'] = is_array($cart[$row['ID']]) ? $cart[$row['ID']]['quantity'] : $cart[$row['ID']];
                $cartItems[] = $row;
            }
        }
        return $cartItems;
    }

    public function generateMaKH() {
        $sql = "SELECT MaKhachHang FROM donhang ORDER BY MaKhachHang DESC LIMIT 1";
        $result = Database::getInstance()->getOne($sql);
        if ($result && preg_match('/kh(\d+)/', $result['MaKhachHang'], $matches)) {
            $number = (int)$matches[1] + 1;
        } else {
            $number = 1;
        }
        return (int)str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function addBill($data)
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();

        // 1. Lưu đơn hàng vào bảng donhang
        $sql = "INSERT INTO donhang (MaKhachHang, TongTien, NgayTao, MaPTTT, MaPTVC, TrangThai) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $data['MaKhachHang'],
            $data['TongTien'],
            date('Y-m-d H:i:s'),
            $data['MaPTTT'],
            $data['MaPTVC'],
            $data['TrangThai']
        ]);
        // 2. Lấy ID đơn hàng vừa tạo (chuẩn PDO)
        $maDonHang = $conn->lastInsertId();

        // 3. Lưu từng sản phẩm vào donhangchitiet
        foreach ($data['cartItems'] as $item) {
            $sql_ct = "INSERT INTO donhangchitiet (MaDonHang, MaSanPham, SoLuong, Gia, TenKhachHang, DiaChi, SoDienThoai)
                       VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt_ct = $conn->prepare($sql_ct);
            $stmt_ct->execute([
                $maDonHang,
                $item['ID'],
                $item['quantity'],
                (isset($item['GiaKhuyenMai']) && $item['GiaKhuyenMai'] > 0) ? $item['GiaKhuyenMai'] : $item['GiaGoc'],
                $data['name'],
                $data['address'],
                $data['phone']
            ]);
        }

        return true;
    }

}