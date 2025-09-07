<?php


class CustomerController {
    private $customerModel;

    public function __construct() {
        require_once '../frontend/model/CustomerModel.php';
        $this->customerModel = new CustomerModel();
    }

    public function renderCustomer() {
        $customers = $this->customerModel->getAllCustomers();
        require_once 'view/customer.php';
    }

    public function deleteCustomer($id) {
        $this->customerModel->deleteCustomer($id);
        header("Location: index.php?page=customer");
    }
}
?>
