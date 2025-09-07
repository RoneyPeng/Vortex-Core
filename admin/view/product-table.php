<div class="table-container">
    <div class="table-header">
        <h3>Danh sách sản phẩm</h3>
        <input type="text" class="search-box" placeholder="Tìm kiếm sản phẩm...">
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $products = [
                ['#001', 'iPhone 15 Pro Max', 'Điện thoại', '29,990,000 ₫', 25, 'Hoạt động', '15/12/2024'],
                ['#002', 'Samsung Galaxy S24', 'Điện thoại', '22,990,000 ₫', 18, 'Hoạt động', '14/12/2024'],
                ['#003', 'MacBook Pro M3', 'Laptop', '45,990,000 ₫', 8, 'Hoạt động', '13/12/2024'],
                ['#004', 'iPad Air', 'Tablet', '16,990,000 ₫', 0, 'Hết hàng', '12/12/2024'],
                ['#005', 'AirPods Pro', 'Phụ kiện', '6,990,000 ₫', 45, 'Hoạt động', '11/12/2024'],
            ];

            foreach ($products as $p) {
                $statusClass = ($p[5] === 'Hoạt động') ? 'active' : 'inactive';
                echo "<tr>
                    <td>{$p[0]}</td>
                    <td><img src='https://via.placeholder.com/50' alt='Product' class='product-img'></td>
                    <td>{$p[1]}</td>
                    <td>{$p[2]}</td>
                    <td>{$p[3]}</td>
                    <td>{$p[4]}</td>
                    <td><span class='status {$statusClass}'>{$p[5]}</span></td>
                    <td>{$p[6]}</td>
                    <td>
                        <div class='action-buttons'>
                            <button class='btn btn-sm btn-view'>○</button>
                            <button class='btn btn-sm btn-edit'>✎</button>
                            <button class='btn btn-sm btn-delete'>✕</button>
                        </div>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="pagination">
        <button class="page-btn">« Trước</button>
        <button class="page-btn active">1</button>
        <button class="page-btn">2</button>
        <button class="page-btn">3</button>
        <button class="page-btn">Tiếp »</button>
    </div>
</div>
