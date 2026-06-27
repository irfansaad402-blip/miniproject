<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial;
    background: #0f0f0f;
    color: #fff;
}

.form-container {
    max-width: 450px;
    margin: 60px auto;
    background: #1c1c1c;
    padding: 30px;
    border-radius: 8px;
    border: 1px solid #333;
}

.form-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #ff9800;
}

.form-container input[type="text"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    background: #2a2a2a;
    border: 1px solid #444;
    color: #fff;
    border-radius: 5px;
    font-size: 14px;
}

.form-container input[type="text"]:focus {
    outline: none;
    border-color: #ff9800;
}

.form-container input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    background: #2a2a2a;
    border: 1px solid #444;
    color: #ddd;
    border-radius: 5px;
}

.form-container button {
    width: 100%;
    padding: 12px;
    background: #ff9800;
    color: #000;
    border: none;
    border-radius: 5px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.form-container button:hover {
    background: #fff;
}

@media (max-width: 480px) {
    .form-container {
        margin: 30px 15px;
        padding: 20px;
    }
}
 a{
  margin-top: 10px;
        display:flex;
        justify-content:center;
        align-items:center;
        height:1px;
        background:#0f0f0f;
        color:white;
        font-family:Arial;   
 background:#1c1c1c;
 justify-content: center;
        padding:20px;
        border-radius:10px;
        text-align:center;
        border:1px solid #333;
        text-decoration: none;
        background-color: #ff9800;
        color: black;
}
a:hover{
     background-color: white;
}
</style>

<div class="form-container">
    <h2>Add Product</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name">
        <input type="text" name="price" placeholder="Price">
        <input type="file" name="image">
        <button type="submit" name="save">Create Card</button>
         <a href='dashboard.php'>Go Back To Home</a>
    </form>
</div>

<?php
$conn = mysqli_connect("localhost","root","","employee_db");

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "upload/".$image);

    mysqli_query($conn,
        "INSERT INTO products(name,price,image)
         VALUES('$name','$price','$image')");
}

?>
