<?php
require_once 'Database.php';

class OrderModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAllOrders() {
        $sql = "SELECT 
            donhang.ID, 
            khachhang.TenKhachHang, 
            donhang.TongTien, 
            donhang.NgayTao, 
            donhang.TrangThai 
            FROM donhang
            JOIN khachhang ON donhang.MaKhachHang = khachhang.ID
            ORDER BY donhang.NgayTao DESC";
        return $this->db->getAll($sql);
    }
    
    // Bỏ comment phương thức getOrderById()
    public function getOrderById($orderId) {
        $sql = "SELECT * FROM donhang WHERE ID = ?";
        return $this->db->getOne($sql, [$orderId]);
    }
    
    public function getOrderDetails($orderId) {
        $sql = "SELECT 
            sp.TenSanPham, 
            ctdh.SoLuong, 
            ctdh.Gia AS DonGia,
            ctdh.TenKhachHang, 
            ctdh.DiaChi, 
            ctdh.SoDienThoai
        FROM donhangchitiet ctdh
        JOIN sanpham sp ON ctdh.MaSanPham = sp.ID
        WHERE ctdh.ID = ?";
        
        return $this->db->getAll($sql, [$orderId]);
    }
}
?>
    <!-- // public function getOrderById($orderId) {
    //     $sql = "SELECT * FROM donhang WHERE ID = ?";
    //     return $this->db->getOne($sql, [$orderId]);
    // }

    // public function getOrderDetails($orderId) {
    //     $sql = "SELECT sp.TenSanPham, ctdh.SoLuong, ctdh.DonGia
    //             FROM donhangchitiet ctdh
    //             JOIN sanpham sp ON ctdh.ID = sp.ID
    //             WHERE ctdh.MaDonHang = ?";
    //     return $this->db->getAll($sql, [$orderId]);
    // }

?> -->
