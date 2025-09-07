<!-- ======================= BANNER ĐẦU TRANG ======================= -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<div class="banner-hero">
    <div class="swiper banner-swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="../public/img/banner-iphone16.png" alt="">
                <div class="banner-overlay"></div>
            </div>
            <div class="swiper-slide">
                <img src="../public/img/banner-loa.jpg" alt="">
                <div class="banner-overlay"></div>
            </div>
            <div class="swiper-slide">
                <img src="../public/img/banner-tablet.png" alt="">
                <div class="banner-overlay"></div>
            </div>
            <div class="swiper-slide">
                <img src="../public/img/banner-pc.webp" alt="">
                <div class="banner-overlay"></div>
            </div>
            <!-- Thêm các slide khác nếu muốn -->
        </div>
        <!-- Nút chuyển -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <!-- Dots -->
        <div class="swiper-pagination"></div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    const swiper = new Swiper('.banner-swiper', {
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true
        },
        effect: 'fade'
    });
</script>

<!-- ======================= DANH MỤC SẢN PHẨM ======================= -->
<section class="category">
    <div class="small-title">
        <img src="../public/img/icons/Rectangle 18.png" alt="">
        <h5>Danh Mục</h5>
    </div>
    <h2>Xem Theo Danh Mục</h2>
    <div class="category-menu">
        <!-- Danh sách các danh mục sản phẩm -->
        <a href="?page=category&id=1">
            <div class="category-items">
                <i class="fa-solid fa-mobile-screen-button fa-2xl"></i>
                <span>Điện Thoại</span>
            </div>
        </a>
        <a href="?page=category&id=2">
            <div class="category-items">
                <i class="fa-solid fa-laptop fa-2xl"></i>
                <span>Laptop</span>
            </div>
        </a>
        <a href="?page=category&id=3">
            <div class="category-items">
                <i class="fa-solid fa-desktop fa-2xl"></i>
                <span>Máy Tính</span>
            </div>
        </a>
        <a href="?page=category&id=4">
            <div class="category-items">
                <i class="fa-solid fa-tablet-screen-button fa-2xl"></i>
                <span>Máy Tính Bảng</span>
            </div>
        </a>
        <a href="?page=category&id=5">
            <div class="category-items">
                <i class="fa-solid fa-keyboard fa-2xl"></i>
                <span>Linh Kiện</span>
            </div>
        </a>
        <a href="?page=category&id=6">
            <div class="category-items">
                <i class="fa-solid fa-volume-high fa-2xl"></i>
                <span>Loa</span>
            </div>
        </a>
    </div>
</section>

<!-- ======================= SẢN PHẨM NỔI BẬT ======================= -->
<section class="product">
    <div class="small-title">
        <img src="../public/img/icons/Rectangle 18.png" alt="">
        <h5>Sản phẩm</h5>
    </div>
    <h2>Sản Phẩm Nổi Bật</h2>
    <div class="pro-by-cate">
        <!-- Danh sách sản phẩm nổi bật (chỉ hiển thị sản phẩm có NoiBat = 1) -->
        <?php if (isset($products)) {
            foreach ($products as $p) {
                if (isset($p['NoiBat']) && $p['NoiBat'] == 1) { ?>
                    <div class="product-items">
                        <!-- Ảnh sản phẩm -->
                        <img src="<?= $p['HinhAnh'] ?>" alt="<?= htmlspecialchars($p['TenSanPham']) ?>">
                        <!-- Tên sản phẩm -->
                        <h3><?= htmlspecialchars($p['TenSanPham']) ?></h3>
                        <p class="short-desc"><?= htmlspecialchars($p['MoTa'] ?? 'Sản phẩm chất lượng, giá tốt!') ?></p>
                        <!-- Hiển thị giá khuyến mãi nếu có, nếu không chỉ hiện giá gốc -->
                        <?php if ($p['GiaKhuyenMai'] != 0) { ?>
                            <span class="sale"><?= number_format($p['GiaKhuyenMai'], 0, ',', '.') ?> VND</span>
                            <span class="price"><?= number_format($p['GiaGoc'], 0, ',', '.') ?> VND</span>
                            <span class="label sale-label">Giảm giá</span>
                        <?php } else { ?>
                            <span class="price"><?= number_format($p['GiaGoc'], 0, ',', '.') ?> VND</span>
                        <?php } ?>
                        <span>
                            <?php if ($p['SoLuong'] > 0) { ?>
                                Chỉ còn <?= $p['SoLuong'] ?> cái
                            <?php } else { ?>
                                Hết Hàng
                            <?php } ?>
                        </span>
                        <!-- Nút xem chi tiết sản phẩm -->
                        <div class="product-actions">
                            <a href="?page=detail&id=<?= $p['ID'] ?>">Xem chi tiết</a>
                            <form action="?page=addcart" method="post">
                                <input type="hidden" name="id" value="<?= $p['ID'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-to-cart">Thêm vào giỏ</button>
                            </form>
                        </div>
                    </div>
        <?php   }
            }
        } ?>
    </div>
</section>

<!-- ======================= BANNER GIỮA TRANG ======================= -->
<div class="banner">
    <img src="../public/img/banner-loa.png" alt="">
</div>

<!-- ======================= SẢN PHẨM MỚI VỀ ======================= -->
<section class="new-arrival">
    <div class="small-title">
        <img src="../public/img/icons/Rectangle 18.png" alt="">
        <h5>Sản Phẩm</h5>
    </div>
    <h2>Sản Phẩm Mới</h2>
    <div class="new-product">
        <!-- Sản phẩm mới bên trái -->
        <div class="new-left new-items">
            <a href=""><img src="../public/img/products/ps5.png" alt=""></a>
        </div>
        <!-- Sản phẩm mới bên phải -->
        <div class="new-right new-items">
            <a href=""><img src="../public/img/products/pc.png" alt=""></a>
            <a href=""><img src="../public/img/products/speaker.png" alt=""></a>
        </div>
    </div>
</section>

<!-- ======================= BANNER DỊCH VỤ CUỐI TRANG ======================= -->
<div class="banner">
    <img src="../public/img/icons/service.png" alt="">
</div>

<style>
    /* Nút sản phẩm */
.product-actions {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    margin-top: 10px;
}

.btn-detail {
    width: 180px;
    padding: 10px 0;
    background: #fff;
    color: #222;
    border: 2px solid #222;
    border-radius: 6px;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
}

.btn-detail:hover {
    background: #222;
    color: #fff;
}

.btn-add-cart {
    width: 180px;
    padding: 10px 0;
    background: #e53935;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-add-cart:hover {
    background: #b71c1c;
}
</style>