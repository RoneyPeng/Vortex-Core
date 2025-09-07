<style>
    /* Form chỉnh sửa */
form {
    max-width: 450px;
    margin: 40px auto;
    padding: 25px 30px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Tiêu đề */
h2 {
    text-align: center;
    color: #222;
    margin-bottom: 25px;
    font-size: 26px;
    font-weight: bold;
}

/* Label */
label {
    font-weight: 600;
    color: #444;
    display: block;
    margin-top: 15px;
}

/* Input và File */
input[type="text"],
input[type="number"],
input[type="file"] {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
}

input[type="text"]:focus,
input[type="number"]:focus,
input[type="file"]:focus {
    border-color: #007BFF;
    outline: none;
}

/* Hình ảnh minh họa */
img {
    display: block;
    margin: 10px 0 20px 0;
    max-width: 120px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

/* Nút cập nhật */
button[type="submit"] {
    background: linear-gradient(135deg, #007BFF, #0056b3);
    color: #fff;
    padding: 12px;
    width: 100%;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

button[type="submit"]:hover {
    background: linear-gradient(135deg, #0056b3, #004494);
    transform: scale(1.02);
}

</style>
<h2>Sửa sản phẩm</h2>
<form method="POST" action="index.php?page=editproduct&id=<?= $product['ID'] ?>" enctype="multipart/form-data">
    <label>Tên sản phẩm:</label>
    <input type="text" name="TenSanPham" value="<?= $product['TenSanPham'] ?>" required><br><br>

    <label>Giá:</label>
    <input type="number" name="GiaGoc" value="<?= $product['GiaGoc'] ?>" required><br><br>

    <label>Giá Khuyến Mãi:</label>
    <input type="number" name="GiaKhuyenMai" value="<?= $product['GiaKhuyenMai'] ?>" required><br><br>
    
    
    <label>Hình ảnh mới (tải file hoặc dán URL):</label>
<input type="file" name="HinhAnh"><br>
<input type="text" name="HinhAnhURL" placeholder="Hoặc dán link ảnh"><br>
<img src="<?= $product['HinhAnh'] ?>" width="100"><br><br>


    <button type="submit">Cập nhật</button>
</form>
