<style>
/* Tiêu đề */
.page-title {
    font-size: 22px;
    font-weight: bold;
    margin: 15px 0;
    color: #333;
    text-align: center; /* canh giữa */
}

/* Khung bao ngoài */
.content {
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    width: 90%; /* khung nhỏ gọn */
}

/* Bảng */
.table {
    width: 95%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin: 0 auto 50px auto; /* canh giữa */
}

.table th {
    background: #4e73df;
    color: #fff;
    padding: 12px;
    text-align: center;
}

.table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: center;
}

/* Nút */
.btn {
    padding: 5px 10px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
    color: #fff;
}

.btn-detail {
    background: #1cc88a;
}

.btn-delete {
    background: #e74a3b;
}

/* Trạng thái */
.status {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: bold;
}

.status.pending {
    background: #f6c23e;
    color: #fff;
}

.status.success {
    background: #1cc88a;
    color: #fff;
}

.status.cancel {
    background: #e74a3b;
    color: #fff;
}
</style>

<!-- Tiêu đề để riêng -->
<h2 class="page-title">Danh sách đơn hàng</h2>

<div class="content">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Ngày tạo</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($orders)): ?>
                <?php foreach($orders as $order): ?>
                    <tr>
                        <td><?= $order['ID'] ?></td>
                        <td><?= $order['TenKhachHang'] ?></td>
                        <td><?= number_format($order['TongTien'], 0, ',', '.') ?> VND</td>
                        <td><?= $order['NgayTao'] ?></td>
                        <td>
                            <?php if($order['TrangThai'] == 1): ?>
                                <span class="status pending">Đang xử lý</span>
                            <?php elseif($order['TrangThai'] == 2): ?>
                                <span class="status success">Hoàn tất</span>
                            <?php else: ?>
                                <span class="status cancel">Hủy</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?page=orderdetail&id=<?= $order['ID'] ?>" class="btn btn-detail">Chi tiết</a>
                            <a href="?page=deleteorder&id=<?= $order['ID'] ?>" class="btn btn-delete">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">Chưa có đơn hàng nào</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
