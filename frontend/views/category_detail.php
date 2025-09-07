<section class="product">
    <!-- Thanh tìm kiếm & sắp xếp -->
    <div class="product-toolbar">
        <form method="get" action="" class="search-form">
            <input type="hidden" name="page" value="category"> <!-- Đổi từ category_detail thành category -->
            <input type="hidden" name="id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
            <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
            <button type="submit">Tìm kiếm</button>
        </form>
        <form method="get" action="" class="sort-form">
            <input type="hidden" name="page" value="category"> <!-- Đổi từ category_detail thành category -->
            <input type="hidden" name="id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
            <input type="hidden" name="keyword" value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
            <select name="sort" onchange="this.form.submit()">
                <option value="">Sắp xếp</option>
                <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : ''; ?>>Giá tăng dần</option>
                <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : ''; ?>>Giá giảm dần</option>
                <option value="name_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : ''; ?>>Tên A-Z</option>
                <option value="name_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'name_desc') ? 'selected' : ''; ?>>Tên Z-A</option>
            </select>
        </form>
    </div>

    <div class="pro-by-cate">
        <!-- Danh sách sản phẩm bán chạy -->
        <?php if (isset($products)) {
            foreach ($products as $p) { ?>
                <div class="product-items">
                    <img src="<?= $p['HinhAnh'] ?>" alt="">
                    <h3><?= $p['TenSanPham'] ?></h3>
                    <p class="short-desc"><?= htmlspecialchars($p['MoTa'] ?? 'Sản phẩm chất lượng, giá tốt!') ?></p>

                    <?php if ($p['GiaKhuyenMai'] != 0) { ?>
                        <span class="sale"><?= number_format($p['GiaKhuyenMai'], 0, ',', '.') ?> VND</span>
                        <span class="price"><?= number_format($p['GiaGoc'], 0, ',', '.') ?> VND</span>
                        <span class="label sale-label">Giảm giá</span>
                    <?php  } else { ?>
                        <span class="price"><?= number_format($p['GiaGoc'], 0, ',', '.') ?> VND</span>
                    <?php } ?>
                    <span>
                        <?php if ($p['SoLuong'] > 0) { ?>
                            Chỉ còn <?= $p['SoLuong'] ?> cái
                        <?php } else { ?>
                            Hết Hàng
                        <?php } ?>
                    </span>
                    <a href="?page=detail&id=<?= $p['ID'] ?>">Xem chi tiết</a>
                    <button class="add-to-cart">Thêm vào giỏ</button>
                </div>
        <?php  }
        } ?>
    </div>
</section>