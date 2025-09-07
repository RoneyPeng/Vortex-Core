<style>
.main-category {
    margin-left: 190px;
    padding: 20px;
}
    /* Tiêu đề chính */
h2 {
    text-align: center;
    color: #333;
    margin-top: 20px;
    font-size: 28px;
    font-weight: bold;
}

/* Nút thêm danh mục */
a button {
    background-color: #28a745;
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    margin: 20px;
    cursor: pointer;
    transition: 0.3s;
}

a button:hover {
    background-color: #218838;
}

/* Bảng */
table {
    width: 90%;
    margin: 0 auto 40px auto;
    border-collapse: collapse;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

/* Tiêu đề bảng */
th {
    background-color: #007bff;
    color: white;
    padding: 12px;
    text-align: center;
}

/* Dòng dữ liệu */
td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

/* Ảnh nhỏ */
td img {
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* Link thao tác */
td a {
    text-decoration: none;
    color: #007bff;
    margin: 0 6px;
    font-weight: bold;
}

td a:hover {
    text-decoration: underline;
}

</style>
<div class="main-category">
<h2>QUẢN LÝ DANH MỤC</h2>
<a href="?page=showaddcate"><button>Thêm danh mục</button></a>
<table>
    <tr>
        <th>STT</th>
        <th>Tên danh mục</th>
        <th>Thao tác</th>
    </tr>
    <?php foreach($categories as $key => $value) {?>
    <tr>
        <td><?= $key + 1 ?></td>
        <td><?= $value['TenDanhMuc'] ?></td>
        <td>
            <a href="?page=deletecate&id=<?= $value['ID'] ?>">Xoá</a>
            <a href="?page=showeditcate&id=<?= $value['ID'] ?>">Sửa</a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>