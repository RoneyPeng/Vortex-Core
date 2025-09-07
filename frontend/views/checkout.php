<div class="container checkout-page">
    <form method="post" action="?page=checkout" class="checkout-form-row" style="display:flex;gap:48px;justify-content:center;">
        <div class="billing-form" style="flex:1;max-width:400px;">
            <h2>Chi tiết đơn hàng</h2>
            <label>Họ Tên *</label>
            <input type="text" name="name" required>
            <label>Địa Chỉ *</label>
            <input type="text" name="address" required>
            <label>Số đường, tòa nhà (tùy chọn)</label>
            <input type="text" name="apartment">
            <label>Thành Phố, Tỉnh</label>
            <input type="text" name="city" required>
            <label>Số điện thoại*</label>
            <input type="text" name="phone" required>
            <label>Địa chỉ Email*</label>
            <input type="email" name="email" required>
            <div>
                <input type="checkbox" id="save-info" name="save_info" checked>
                <label for="save-info" style="display:inline;">Lưu lại thông tin này cho lần đặt hàng tiếp theo</label>
            </div>
        </div>

        <div class="order-summary" style="flex:1;max-width:400px;">
            <?php
            $subtotal = 0;
            foreach($cartItems as $p):
                $gia = (isset($p['GiaKhuyenMai']) && $p['GiaKhuyenMai'] > 0) ? $p['GiaKhuyenMai'] : $p['GiaGoc'];
            ?>
                <div class="order-p">
                    <img src="<?= $p['HinhAnh'] ?>">
                    <span style="flex:1;"><?= $p['TenSanPham'] ?></span>
                    <span><?= number_format($gia, 0, ',', '.') ?> VND</span>
                </div>
                <?php $subtotal += $gia * $p['quantity']; ?>
            <?php endforeach; ?>
            <div class="divider"></div>
            <div class="order-row">
                <span>Subtotal:</span>
                <span><?= number_format($subtotal, 0, ',', '.') ?> VND</span>
            </div>
            <div class="order-row">
                <span>Phí giao hàng:</span>
                <span>
                    <?= $shipping_fee == 0 ? 'Miễn phí' : number_format($shipping_fee, 0, ',', '.') . ' VND' ?>
                </span>
            </div>
            <div class="order-row bold">
                <span>Tổng cộng:</span>
                <span><?= number_format($subtotal + $shipping_fee, 0, ',', '.') ?> VND</span>
            </div>
            <div class="payment-methods">
                <label><input type="radio" name="MaPTTT" value="1" checked> Tiền mặt</label>
                <label><input type="radio" name="MaPTTT" value="2"> Ngân hàng</label>
            </div>
            <div class="shipping-methods">
                <label><input type="radio" name="MaPTVC" value="1" checked> Giao hàng tiêu chuẩn</label>
                <label><input type="radio" name="MaPTVC" value="2"> Giao hàng nhanh</label>
            </div>
            <div class="coupon-row">
                <input type="text" name="coupon" placeholder="Mã khuyến mãi">
                <button type="button" class="btn">Áp dụng mã khuyến mãi</button>
            </div>
            <button type="submit" class="btn place-order-btn">Đặt Hàng</button>
        </div>
    </form>
</div>