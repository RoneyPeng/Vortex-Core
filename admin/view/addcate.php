<style>
    /* Toàn bộ form */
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
}

/* Nút thêm */
button {
    background-color: #007BFF;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
}

button:hover {
    background-color: #0056b3;
}

</style>
<h2>THÊM DANH MỤC</h2>

<form action="?page=addcate" method="post" enctype="multipart/form-data">
    <div>
        <label for="TenDanhMuc">Tên danh mục:</label><br>
        <input type="text" name="TenDanhMuc" ><br><br>
    </div>
    
    
    <button type="submit">Thêm</button>
</form>
