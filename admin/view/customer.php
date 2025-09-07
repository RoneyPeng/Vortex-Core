<style>
.main-customer {
    margin-left: 190px;
    padding: 20px;
}

/* Tiêu đề chính */
.main-category h2 {
    text-align: center;
    color: #333;
    margin-top: 20px;
    font-size: 28px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Bảng danh sách */
table {
    width: 90%;
    margin: 30px auto;
    border-collapse: collapse;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', sans-serif;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
}

/* Tiêu đề bảng */
thead th {
    background-color: #007bff;
    color: white;
    padding: 14px 10px;
    text-align: center;
    font-size: 16px;
}

/* Dòng dữ liệu */
tbody td {
    padding: 12px 10px;
    text-align: center;
    border-bottom: 1px solid #eee;
    font-size: 15px;
}

/* Dòng cuối không có border */
tbody tr:last-child td {
    border-bottom: none;
}

/* Link thao tác */
td a {
    text-decoration: none;
    color: #007bff;
    font-weight: 600;
    transition: color 0.3s;
}

td a:hover {
    color: #0056b3;
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .main-category {
        margin-left: 0;
        padding: 10px;
    }

    table {
        width: 100%;
        font-size: 14px;
    }

    thead {
        display: none;
    }

    tbody td {
        display: block;
        text-align: right;
        position: relative;
        padding-left: 50%;
    }

    tbody td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        width: 45%;
        padding-right: 10px;
        font-weight: bold;
        text-align: left;
    }

    tbody tr {
        margin-bottom: 10px;
        display: block;
        border-bottom: 2px solid #f0f0f0;
    }
}
</style>

<div class="main-customer">
    <h2>Danh sách khách hàng</h2>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Pass</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $cus): ?>
                <tr>
                    <td><?= $cus['ID'] ?></td>
                    <td><?= $cus['Email'] ?></td>
                    <td><?= $cus['Pass'] ?></td>
                    <td>
                        <a href="index.php?page=deletecustomer&id=<?= $cus['ID'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
