<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>VortexCore Store</title>
  <link rel="stylesheet" href="../public/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

  <!-- Banner khuyến mãi -->
  <div class="top-banner">
    Ưu đãi mùa hè, miễn phí giao hàng hỏa tốc – giảm 50%! <a href="#">Mua ngay!</a>
  </div>

  <nav class="navbar">
    <div class="logo">VortexCore</div>
    <ul class="nav-links">
      <li><a href="?page=home">Trang chủ</a></li>
      <li><a href="?page=contact">Liên hệ</a></li>
      <li><a href="?page=about">Giới thiệu</a></li>
       <?php if (isset($_SESSION['user'])): ?>
        <!-- Khi đã đăng nhập -->
        <?php if (isset($_SESSION['user'])): ?>
    <li><a href="?page=profile"><i class="fa fa-user"></i></a></li>
    <li><a href="controller/logout.php"><i class="fa fa-sign-out-alt"></i></a></li>
<?php endif; ?>

      <?php else: ?>
        <!-- Khi chưa đăng nhập -->
        <li><a href="?page=register">Đăng ký</a></li>
        <li><a href="?page=login">Đăng nhập</a></li>
      <?php endif; ?>
    </ul>
    <div class="nav-icons">

      <i class="fa fa-heart icon"></i>
      <a href="?page=cart" style="text-decoration: none; color:black"><i class="fa fa-shopping-cart icon"></i>
        <span>
          <?php

          $total = 0;
          if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $p) {
              $total += $p['quantity'];
            }
          }
          echo $total;
          ?>
        </span>
      </a>
    </div>
  </nav>
  <main>
    <div class="container">