<?php
require_once '../frontend/model/OrderModel.php';

class OrderController {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new OrderModel();
    }

    // Hiển thị danh sách đơn hàng
    public function renderOrder() {
        $orders = $this->orderModel->getAllOrders();
        include 'view/order_list.php';
    }

    // Hiển thị chi tiết đơn hàng
    public function renderOrderDetail($orderId) {
        $order = $this->orderModel->getOrderById($orderId);
        $details = $this->orderModel->getOrderDetails($orderId);
        include 'view/order_detail.php';
    }
}
