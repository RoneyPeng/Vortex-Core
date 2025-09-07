<?php
session_start();
require_once 'controller/CartController.php';
require_once 'controller/ProductController.php';
require_once 'controller/UserController.php';
$cartController = new CartController();
$productController = new ProductController();
$userController = new UserController();
// Xử lý POST trước khi render
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $cartController->removeFromCart($_POST['remove_id']);
    } elseif (isset($_POST['add_id'])) {
        $cartController->addCart($_POST['add_id'], $_POST['quantity'] ?? 1);
    }
}
require_once('views/header.php');
// Khởi tạo
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
switch ($page) {
	case 'home':
		require_once('controller/ProductController.php');
		$productController = new ProductController();
		$productController->renderHome();
		break;

	case 'contact':
		echo "Vô liên hệ";
		break;

	case 'about':
		echo "Vô giới thiệu";
		break;

	case "detail":
		$id = $_GET['id'];
		require_once('controller/ProductController.php');
		$productController = new ProductController();
		$productController->renderDetail($id);
		break;

	case "addcart":
		$id = $_POST['id'];
		$quantity = $_POST['quantity'];
		require_once('controller/CartController.php');
		$cartController = new CartController();
		$cartController->addCart($id, $quantity);
		break;

	case "cart":
		require_once('controller/CartController.php');
		$cartController = new CartController();
		$cartController->renderCart();
		break;


	case "increase":
		$id = $_GET['id'] ?? null;
		if ($id) $cartController->increaseQuantity($id);
		break;

	case "decrease":
		$id = $_GET['id'] ?? null;
		if ($id) $cartController->decreaseQuantity($id);
		break;

	case "remove":
		$id = $_POST['remove_id'] ?? null;
		if ($id) $cartController->removeFromCart($id);
		break;


	case 'register':
		require_once('controller/UserController.php');
		$userController = new UserController();
		$userController->renderRegister();
		break;

	case 'login':
		require_once('controller/UserController.php');
		$userController = new UserController();
		$userController->renderLogin();
		break;

	case "category":
		$id = $_GET['id'];
		// echo $id;
		require_once('controller/ProductController.php');
		$productController = new ProductController();
		$productController->renderProByCate($id);
		break;

	case 'checkout':
		require_once('controller/CheckoutController.php');
		$checkout = new CheckoutController();
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$checkout->addBill($_POST);
		} else {
			$checkout->renderCheckout();
		}
		break;
	case 'checkout_success':
		require('views/checkout_success.php');
		break;

	default:
		echo "Không tồn tại trang đó";
		break;
}
require_once('views/footer.php');
