<?php
require_once('Database.php');
class ProductModel
{
    public function getAllProduct()
    {
        $sql = "SELECT * FROM sanpham";
        return Database::getInstance()->getAll($sql);
    }

    //Lấy sản phẩm theo danh mục
    public function getProByCate($id)
    {
        $sql = "SELECT * FROM sanpham Where MaDanhMuc=$id";
        return Database::getInstance()->getAll($sql);
    }

    public function addProduct($data)
    {
        $sql = "INSERT INTO sanpham (TenSanPham, GiaGoc, GiaKhuyenMai, HinhAnh) VALUES (?, ?, ?, ?)";
        $params = [$data['TenSanPham'], $data['GiaGoc'], $data['GiaKhuyenMai'], $data['HinhAnh']];
        return Database::getInstance()->execute($sql, $params);
    }

    public function deleteProduct($id)
    {
        $sql = "DELETE FROM sanpham WHERE ID = ?";
        return Database::getInstance()->execute($sql, [$id]);
    }

    public function getProductById($id)
    {
        $sql = "SELECT * FROM sanpham WHERE ID = ?";
        return Database::getInstance()->getOne($sql, [$id]);
    }

    public function editProduct($data)
    {
        $sql = "UPDATE sanpham SET TenSanPham = ?, GiaGoc = ?, GiaKhuyenMai = ?, HinhAnh = ? WHERE ID = ?";
        $params = [$data['TenSanPham'], $data['GiaGoc'], $data['GiaKhuyenMai'], $data['HinhAnh'], $data['id']];
        return Database::getInstance()->execute($sql, $params);
    }
    public function getRelateProduct($id)
    {
        $sql = "SELECT * FROM sanpham WHERE MaDanhmuc = (SELECT MaDanhmuc from sanpham where ID=$id)";
        return Database::getInstance()->getAll($sql);
    }

    public function getProductsByPage($limit, $offset)
    {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT * FROM sanpham LIMIT $limit OFFSET $offset";
        return Database::getInstance()->getAll($sql);
    }

    public function getTotalProducts()
    {
        $sql = "SELECT COUNT(*) as total FROM sanpham";
        $result = Database::getInstance()->getOne($sql);
        return $result ? $result['total'] : 0;
    }

    public function getcoutProByCate()
    {
        $sql = "SELECT TenDanhMuc, COUNT(sanpham.ID) as SoLuong FROM sanpham INNER JOIN danhmuc ON sanpham.MaDanhMuc = danhmuc.ID GROUP BY TenDanhMuc";
        return Database::getInstance()->getAll($sql);
    }
}
