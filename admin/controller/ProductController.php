<?php
class ProductController
{
    private $productModel;

    public function __construct()
    {
        require_once '../frontend/model/ProductModel.php';
        $this->productModel = new ProductModel();
    }

    public function renderProduct()
    {
        $products = $this->productModel->getAllProduct();
        $limit = 5; // số sản phẩm mỗi trang
        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;
        $offset = ($page - 1) * $limit;

        $totalProducts = $this->productModel->getTotalProducts();
        $totalPages = ceil($totalProducts / $limit);

        $products = $this->productModel->getProductsByPage($limit, $offset);

        require 'view/product.php';
    }

    public function renderAddProduct()
    {
        require_once 'view/addproduct.php';
    }

    public function addProduct($data)
    {
        $data['HinhAnh'] = $_FILES['HinhAnh']['name'];
        move_uploaded_file($_FILES['HinhAnh']['tmp_name'], "../public/img/" . $data['HinhAnh']);
        $this->productModel->addProduct($data);
        header("Location: index.php?page=product");
    }

    public function deleteProduct($id)
    {
        $this->productModel->deleteProduct($id);
        header("Location: index.php?page=product");
    }

    public function renderEditProduct($id)
    {
        $product = $this->productModel->getProductById($id);
        require_once 'view/editproduct.php';
    }

    public function editProduct($data)
    {
        $product = $this->productModel->getProductById($data['ID']);

        // Mặc định giữ ảnh cũ
        $data['HinhAnh'] = $product['HinhAnh'];

        // Nếu upload file mới
        if (!empty($_FILES['HinhAnh']['name'])) {
            $fileName = basename($_FILES['HinhAnh']['name']);
            $targetPath = "../public/img/" . $fileName;
            if (move_uploaded_file($_FILES['HinhAnh']['tmp_name'], $targetPath)) {
                $data['HinhAnh'] = $targetPath;
            }
        }
        // Nếu nhập URL ảnh
        elseif (!empty($_POST['HinhAnhURL'])) {
            $imageUrl = $_POST['HinhAnhURL'];
            $fileName = basename(parse_url($imageUrl, PHP_URL_PATH));
            $targetPath = "../public/img/" . $fileName;

            $imageContent = file_get_contents($imageUrl);
            if ($imageContent !== false) {
                file_put_contents($targetPath, $imageContent);
                $data['HinhAnh'] = $targetPath;
            }
        }

        $this->productModel->editProduct($data);
        header("Location: index.php?page=product");
    }
}
