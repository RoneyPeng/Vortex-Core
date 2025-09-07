<link href="../public/css/detail.css" rel="stylesheet">
<link href="../public/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

<!-- Cart Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8 table-responsive mb-5">
            <table class="table table-bordered text-center mb-0">
                <thead class="bg-secondary text-dark">
                    <tr>
                        <th>Sản Phẩm</th>
                        <th>Giá </th>
                        <th>Số lượng</th>
                        <th>Tổng</th>
                        <th>Xóa</th>
                    </tr>
                </thead>

                <tbody class="align-middle">
                    <?php if (!empty($_SESSION['cart'])): ?>
                        <?php foreach($_SESSION['cart'] as $p): ?>
                            <?php if (!isset($p['ID'])) continue; // tránh phần tử rỗng ?>
                            <tr>
                                <td class="align-middle">
                                    <img src="<?= isset($p['HinhAnh']) ? $p['HinhAnh'] : 'no-image.png' ?>" 
                                         alt="" style="width: 50px;"> 
                                    <?= isset($p['TenSanPham']) ? $p['TenSanPham'] : 'Sản phẩm không tồn tại' ?>
                                </td>
                                <td class="align-middle">
                                    <?= isset($p['GiaKhuyenMai']) ? number_format((float)$p['GiaKhuyenMai'], 0, ',', '.') . '₫' : '0₫' ?>
                                </td>

                                <td class="align-middle">
                                    <div class="input-group quantity mx-auto" style="width: 100px;">
                                        <a href="?page=decrease&id=<?= $p['ID'] ?>">
                                            <div class="input-group-btn">
                                                <button class="btn btn-sm btn-primary btn-minus">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                        </a>

                                        <span class="form-control form-control-sm bg-secondary text-center">
                                            <?= isset($p['quantity']) ? $p['quantity'] : 0 ?>
                                        </span>

                                        <a href="?page=increase&id=<?= $p['ID'] ?>">
                                            <div class="input-group-btn">
                                                <button class="btn btn-sm btn-primary btn-plus">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </a>
                                    </div>
                                </td>

                                <td class="align-middle">
                                    <?= (isset($p['GiaKhuyenMai'], $p['quantity'])) 
                                        ? number_format((float)$p['GiaKhuyenMai'] * (int)$p['quantity'], 0, ',', '.') . '₫' 
                                        : '0₫' ?>
                                </td>
                                <td class="align-middle">
                                    <form method="POST" action="">
                                        <input type="hidden" name="remove_id" value="<?= $p['ID'] ?>">
                                        <button class="btn btn-sm btn-primary" type="submit">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Giỏ hàng trống</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Thanh toán -->
        <div class="col-lg-4">
            <form class="mb-5" action="index.php?page=apply-discount" method="post">
                <div class="input-group">
                    <input type="text" name="discount_code" class="form-control p-4" placeholder="Mã giảm giá">
                    <div class="input-group-append">
                        <button class="btn btn-primary">Áp dụng mã</button>
                    </div>
                </div>
            </form>

    

    
            <div class="card border-secondary mb-5">
                <div class="card-header bg-secondary border-0">
                    <h4 class="font-weight-semi-bold m-0">Thanh toán</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 pt-1">
                        <h6 class="font-weight-medium">Tạm tính</h6>
                        <h6 class="font-weight-medium"><?= number_format((float)$tong_tien, 0, ',', '.') ?>₫</h6>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <h6 class="font-weight-medium">Giảm giá</h6>
                        <h6 class="font-weight-medium">-<?= number_format((float)$giam_gia, 0, ',', '.') ?>₫</h6>
                    </div>
                </div>
                <div class="card-footer border-secondary bg-transparent">
                    <div class="d-flex justify-content-between mt-2">
                        <h5 class="font-weight-bold">Tổng cộng</h5>
                        <h5 class="font-weight-bold">
                            <?= number_format((float)($tong_tien - $giam_gia), 0, ',', '.') ?>₫
                        </h5>
                    </div>
                    <a href="?page=checkout" class="btn btn-block btn-primary my-3 py-3">Tiến hành thanh toán</a>
                </div>
            </div>
        </div>
    </div>
</div>
