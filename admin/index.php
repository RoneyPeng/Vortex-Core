<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>
    <div class="admin-container">

        <!-- Sidebar Menu -->
        <?php include 'view/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">

            <!-- Header -->
            <?php include 'view/header.php'; ?>

            <?php
             require_once 'controller/CategoryController.php';
            $categoryController = new CategoryController();
            require_once 'controller/ProductController.php';
            $productController = new ProductController();
            require_once 'controller/CustomerController.php';
            $customerController = new CustomerController();
    $page=$_GET['page'] ?? 'category';
    switch($page){
        case "category":
            $categoryController->renderCategory();
            break;
        case "showaddcate":
            $categoryController->renderAddCategory();
            break;
        case "addcate":
            $data=$_POST;
            $categoryController->addCategory($data);
            break;
        case "deletecate":
            if(isset($_GET['id'])) $id=$_GET['id'];
            $categoryController->deleteCategory($id);
            break;
        case "showeditcate":
            $id=$_GET['id'];
            $categoryController->renderEditcate($id);
            break;
        case "editcate":
            $data=$_POST;
            $data['id']=$_GET['id'];
            $categoryController->editCategory($data);
            break;
        case "product":
            $productController->renderProduct();
            break;
         case "showaddproduct":
            $productController->renderAddProduct();
            break;
        case "addproduct":
            $data = $_POST;
            $productController->addProduct($data);
            break;
        case "deleteproduct":
            $id = $_GET['id'] ?? 0;
            $productController->deleteProduct($id);
            break;
        case "showeditproduct":
            $id = $_GET['id'] ?? 0;
            $productController->renderEditProduct($id);
            break;
        case "editproduct":
            $data = $_POST;
            $data['id'] = $_GET['id'];
            $productController->editProduct($data);
            break;
        case "customer":
            $customerController->renderCustomer();
            break;
        case "satistics":
            // Include statistics logic here
            require_once 'controller/StatisticController.php';
            $statisticController = new StatisticController();
            $statisticController->renderStatistic();
            echo "<h2>Thống kê</h2>";
            // Example: Display some statistics data
            break;
            case "order":
            require_once 'controller/OrderController.php';
            $orderController = new OrderController();
            // Render the order list
            $orderController->renderOrder();
            break;

        case "orderdetail":
            require_once 'controller/OrderController.php';
            $orderController = new OrderController();
            // Render the order detail for a specific order ID
            $id = $_GET['id'] ?? 0;
            $orderController->renderOrderDetail($id);
            break;
        case "deletecustomer":
            if (isset($_GET['id'])) {
            $customerController->deleteCustomer($_GET['id']);
            }
            break;
    }
?>

            <!-- Product Table -->
            <!-- <?php include 'view/product-table.php'; ?> -->

            <!-- Footer -->
            <?php include 'view/footer.php'; ?>
        </div>
    </div>

    <script>
        // Sidebar active menu
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function () {
                document.querySelector('.menu-item.active').classList.remove('active');
                this.classList.add('active');
            });
        });

        // Pagination active
        document.querySelectorAll('.page-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                if (!this.textContent.includes('«') && !this.textContent.includes('»')) {
                    document.querySelector('.page-btn.active').classList.remove('active');
                    this.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>


