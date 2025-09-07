<?php
    class CategoryController {
        //thuộc tính
        private $productModel;
        private $categoryModel;
        //khởi tạo
        public function __construct() {
               require_once '../frontend/model/CategoryModel.php';
               $this->categoryModel = new CategoryModel();
        }
    //tạo trang chủ
    public function renderCategory(){
        $categories=$this->categoryModel->getAllCategory();
        // print_r($categories);
        require_once 'view/category.php';
    } 
    public function renderAddCategory(){
        require_once 'view/addcate.php';
    } 
    public function addCategory($data){
        $this->categoryModel-> addCategory($data);
         header("Location: index.php?page=category");
    } 
    public function deleteCategory($id){
        $this->categoryModel->deleteCategory($id);
        header("Location: index.php?page=category");
    }
    public function renderEditcate($id) {
        $category=$this->categoryModel->getCategoryById($id);
        require_once 'view/editcate.php';
    }
    public function editCategory($data) {
        $category=$this->categoryModel->editCategory($data);
        header("Location: index.php?page=category");
    } 
    }
?>