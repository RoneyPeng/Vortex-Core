<?php
class ProductController
{
    //Thuộc tính
    private $productModel;
    //Khởi tạo
    public function __construct()
    {
        require_once('model/ProductModel.php');
        $this->productModel = new ProductModel();
    }
    //Phương hướng

    //Tạo trang chủ
    public function renderHome()
    {
        $products = $this->productModel->getAllProduct();
        // print_r($products);
        require_once('views/home.php');
    }

    //Tạo trang sản phẩm theo danh mục
    public function renderProByCate($id)
    {
        $products = $this->productModel->getProByCate($id);

        // Chỉ lọc khi có từ khóa tìm kiếm
        if (isset($_GET['keyword']) && trim($_GET['keyword']) !== '') {
            $keyword = mb_strtolower(trim($_GET['keyword']));
            $products = array_filter($products, function($p) use ($keyword) {
                return mb_strpos(mb_strtolower($p['TenSanPham']), $keyword) !== false;
            });
        }

        // Xử lý sắp xếp
        if (isset($_GET['sort'])) {
            if ($_GET['sort'] == 'price_asc') {
                usort($products, function($a, $b) {
                    $aPrice = $a['GiaKhuyenMai'] > 0 ? $a['GiaKhuyenMai'] : $a['GiaGoc'];
                    $bPrice = $b['GiaKhuyenMai'] > 0 ? $b['GiaKhuyenMai'] : $b['GiaGoc'];
                    return $aPrice - $bPrice;
                });
            } elseif ($_GET['sort'] == 'price_desc') {
                usort($products, function($a, $b) {
                    $aPrice = $a['GiaKhuyenMai'] > 0 ? $a['GiaKhuyenMai'] : $a['GiaGoc'];
                    $bPrice = $b['GiaKhuyenMai'] > 0 ? $b['GiaKhuyenMai'] : $b['GiaGoc'];
                    return $bPrice - $aPrice;
                });
            } elseif ($_GET['sort'] == 'name_desc') {
                usort($products, function($a, $b) {
                    return strcmp($a['TenSanPham'], $b['TenSanPham']);
                });
            } elseif ($_GET['sort'] == 'name_asc') {
                usort($products, function($a, $b) {
                    return strcmp($b['TenSanPham'], $a['TenSanPham']);
                });
            }
        }

        require_once('views/category_detail.php');
    }
    
    public function renderProduct()
    {
        $products = $this->productModel->getAllProduct();
        require_once('views/product.php');
    }

    // Tạo trang chi tiết
    public function renderDetail($id)
    {
        $product = $this->productModel->getProductById($id);
        $relateProduct =  $this->productModel->getRelateProduct($id);
        require_once('views/detail.php');
    }
}
