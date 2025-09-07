<?php
class CartController
{
    //Thuộc tính
    private $productModel;
    //Khởi tạo
    public function __construct()
    {
        require_once('model/ProductModel.php');
        $this->productModel = new ProductModel();
    }
    //Thêm sản phẩm vào giỏ hàng
    public function addCart($id, $quantity)
    {

          if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
        $product = $this->productModel->getProductById($id);

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $quantity;
        } else {
            $product['quantity'] = $quantity;
            $_SESSION['cart'][$id] = $product;
        }
    
        header('Location: index.php?page=home');
    }
    // Tăng số lượng sản phẩm trong giỏ hàng
public function increaseQuantity($id)
{
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['ID'] == $id) {
                $item['quantity']++;
                break;
            }
        }
    }
    header("Location: index.php?page=cart");
    exit;
}
// Giảm số lượng sản phẩm trong giỏ hàng
public function decreaseQuantity($id)
{
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['ID'] == $id && $item['quantity'] > 1) {
                $item['quantity']--;
                break;
            }
        }
    }
    header("Location: index.php?page=cart");
    exit;
}
// Xóa sản phẩm khỏi giỏ hàng
public function removeFromCart($id)
{
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['ID'] == $id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        // Sắp xếp lại key sau khi xóa
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: index.php?page=cart");
    exit;
}
    // Hiển thị giỏ hàng  111
 public function renderCart()
{
    $tong_tien = 0;

    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            // Kiểm tra nếu có GiaKhuyenMai thì dùng, ngược lại fallback sang Gia
            $gia = isset($item['GiaKhuyenMai']) && $item['GiaKhuyenMai'] > 0 
                ? $item['GiaKhuyenMai'] 
                : (isset($item['Gia']) ? $item['Gia'] : 0);

            $tong_tien += $gia * $item['quantity'];
        }
    }

    $giam_gia = isset($_SESSION['discount']) ? $_SESSION['discount'] : 0;
    $thanh_tien = max($tong_tien - $giam_gia, 0);

    require_once('views/cart.php');
}
}
