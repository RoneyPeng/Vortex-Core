<style>
form {
    width: 400px;
    margin: 30px auto;
    padding: 20px;
    border: 2px solid #ddd;
    border-radius: 10px;
    background-color: #f9f9f9;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* Tiêu đề */
h2 {
    text-align: center;
    color: #333;
    margin-top: 20px;
}

/* Label */
label {
    font-weight: bold;
    color: #444;
    display: block;
    margin-top: 15px;
}

/* Input và file */
input[type="text"],
input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
    box-sizing: border-box;
}

/* Hình ảnh minh họa */
img {
    margin-top: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    max-width: 100%;
}

/* Nút gửi */
button {
    background-color: #007BFF;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #0056b3;
}

</style>
<h2>Sửa danh mục</h2>
<form action="?page=editcate&id=<?= $category['ID'] ?>" method="post" enctype="multipart/form-data">
    <div>
        <label for="">Tên danh mục</label>
        <input type="text" name="TenDanhMuc" value="<?= $category['TenDanhMuc'] ?>">
    </div>

   

    <button type="submit">Sửa</button>
</form>
