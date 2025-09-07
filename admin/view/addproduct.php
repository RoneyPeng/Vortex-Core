<style>
    /* Container form */
form {
    max-width: 450px;
    margin: 40px auto;
    padding: 25px 30px;
    border-radius: 12px;
    background: #ffffff;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Tiêu đề */
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
    font-size: 28px;
    font-weight: bold;
}

/* Label */
label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #444;
}

/* Input + File Upload */
input[type="text"],
input[type="number"],
input[type="file"] {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    transition: border-color 0.3s ease;
}

input[type="text"]:focus,
input[type="number"]:focus,
input[type="file"]:focus {
    border-color: #007BFF;
    outline: none;
}

/* Nút Thêm */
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
    background: linear-gradient(135deg, #0056b3, #003f7f);
    transform: scale(1.02);
}

</style>
<h2>Thêm sản phẩm</h2>
<form method="POST" action="index.php?page=addproduct" enctype="multipart/form-data">
    <label>Tên sản phẩm:</label>
    <input type="text" name="TenSanPham" required><br><br>

    <label>Giá:</label>
    <input type="number" name="GiaGoc" required><br><br>

    <label>Giá Khuyến Mãi:</label>
    <input type="number" name="GiaKhuyenMai" required><br><br>

    <label>Hình ảnh:</label>
    <input type="file" name="HinhAnh" required><br><br>

    <button type="submit">Thêm</button>
</form>
