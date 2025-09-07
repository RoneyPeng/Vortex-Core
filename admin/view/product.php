<style>
    .main-content {
    margin-left: 120px;
    padding: 20px;
}
   /* Tiêu đề trang */
h2 {
    text-align: center;
    color: #2c3e50;
    margin-top: 30px;
    font-size: 32px;
    font-weight: 700;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Nút Thêm sản phẩm */
a.add-button {
    display: block;
    width: fit-content;
    margin: 20px auto;
    background: linear-gradient(135deg, #4CAF50, #2E7D32);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

a.add-button:hover {
    background: linear-gradient(135deg, #388E3C, #1B5E20);
    transform: translateY(-2px);
}

/* Bảng sản phẩm */
table {
    width: 95%;
    margin: 0 auto 50px auto;
    border-collapse: collapse;
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Header bảng */
th {
    background-color: #3498db;
    color: white;
    padding: 14px;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Dữ liệu bảng */
td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #f0f0f0;
    font-size: 15px;
    color: #333;
}

/* Dòng hover */
tr:hover td {
    background-color: #f9f9f9;
}

/* Ảnh sản phẩm */
td img {
    border-radius: 6px;
    border: 1px solid #ccc;
    max-width: 80px;
    max-height: 80px;
    object-fit: cover;
}

/* Icon hành động (Sửa, Xóa) */
td a {
    text-decoration: none;
    font-size: 18px;
    margin: 0 6px;
    transition: 0.2s;
}

td a:hover {
    opacity: 0.8;
    transform: scale(1.1);
}

td a[href*="edit"] {
    color: #f39c12;
}

td a[href*="delete"] {
    color: #e74c3c;
}
.add-button {
    display: inline-block;
    background: linear-gradient(135deg, #4CAF50, #2E7D32);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    margin: 20px auto;
    text-align: center;
}

.add-button:hover {
    background: linear-gradient(135deg, #388E3C, #1B5E20);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}

</style>
<div class="main-content">
<h2>Danh sách sản phẩm</h2>
<a href="index.php?page=showaddproduct" class="add-button">➕ Thêm sản phẩm</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Tên sản phẩm</th>
        <th>Giá Gốc</th>
        <th>Giá Khuyến Mãi</th>
        <th>Hình ảnh</th>
        <th>Hành động</th>
    </tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= $p['ID'] ?></td>
        <td><?= $p['TenSanPham'] ?></td>
        <td><?= number_format($p['GiaGoc']) ?> VND</td>
        <td><?= number_format($p['GiaKhuyenMai']) ?> VND</td>
        <td><img src="<?= $p['HinhAnh'] ?>" width="80"></td>
        <td>
            <a href="index.php?page=showeditproduct&id=<?= $p['ID'] ?>">✏️</a>
            <a href="index.php?page=deleteproduct&id=<?= $p['ID'] ?>" onclick="return confirm('Xóa sản phẩm này?')">🗑️</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<div style="text-align:center; margin-bottom: 30px;">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="index.php?page=product&page_num=<?= $i ?>"
           style="display:inline-block; padding:8px 12px; margin:0 3px;
                  background: <?= ($i == $page) ? '#3498db' : '#eee' ?>;
                  color: <?= ($i == $page) ? '#fff' : '#333' ?>;
                  border-radius: 5px; text-decoration:none;">
            <?= $i ?>
        </a>
    <?php endfor; ?>
</div>