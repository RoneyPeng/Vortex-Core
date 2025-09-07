<?php
require_once('Database.php');

class CustomerModel {
    public function getAllCustomers() {
        $sql = "SELECT * FROM khachhang";
        return Database::getInstance()->getAll($sql);
    }

    public function deleteCustomer($id) {
        $sql = "DELETE FROM khachhang WHERE ID = ?";
        return Database::getInstance()->execute($sql, [$id]);
    }

    public function getCustomerById($id) {
        $sql = "SELECT * FROM khachhang WHERE ID = ?";
        return Database::getInstance()->getOne($sql, [$id]);
    }
}
?>
