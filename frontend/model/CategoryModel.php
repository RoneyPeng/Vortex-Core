<?php
require_once('Database.php');

class CategoryModel {
    // Lấy tất cả danh mục
    public function getAllCategory() {
        $sql = "SELECT * FROM danhmuc";
        return Database::getInstance()->getAll($sql);
    }

    public function addCategory($data) {
        $sql = "INSERT INTO danhmuc (TenDanhMuc, HinhAnh) VALUES (?, ?)";
        $params = array_values($data);
        return Database::getInstance()->execute($sql, $params);
    }

    public function deleteCategory($id) {
        $sql = "DELETE FROM danhmuc WHERE ID = ?";
        return Database::getInstance()->execute($sql, [$id]);
    }

    public function getCategoryById($id) {
        $sql = "SELECT * FROM danhmuc WHERE ID = ?";
        return Database::getInstance()->getOne($sql, [$id]);
    }
    public function editCategory($data) {
        $sql = "UPDATE danhmuc SET TenDanhMuc=? , HinhAnh=? WHERE ID = ?";
        $params = array_values($data);
        return Database::getInstance()->execute($sql, $params);
    }
}
