<?php
    class StatisticController {
        //thuộc tính
        private $productModel;
        private $categoryModel;
        //khởi tạo
        public function __construct() {
            require_once '../frontend/model/CategoryModel.php';
            $this->categoryModel = new CategoryModel();
            require_once('../frontend/model/ProductModel.php');
            $this->productModel = new ProductModel();
        }
    //tạo trang danh mục
    public function renderStatistic(){
        // $categories=$this->categoryModel->getAllCategory();
        // print_r($categories);
        $products = $this->productModel->getAllProduct();
        // print_r($products);
        $coutProByCate = $this->productModel->getcoutProByCate();
        require_once 'view/statistic.php';
        }
    }
?>
