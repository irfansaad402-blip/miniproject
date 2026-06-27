<?php
session_start();

$conn = mysqli_connect("localhost","root","","employee_db");

if(!$conn){
    die("Database Connection Failed");
}

/* Check user login */
if(!isset($_SESSION['user'])){
    die("Please login first.");
}

$name = $_SESSION['user'];

$address = "Karachi";

/* Get cart items */
$cart = mysqli_query($conn, "SELECT * FROM cart");

if(mysqli_num_rows($cart) == 0){
    echo "Cart is empty!";
    exit();
}

/* Insert orders */
while($row = mysqli_fetch_assoc($cart)){

    $order_name = $row['item_name'];
    $price = $row['price'] * $row['quantity'];

    $insert = "INSERT INTO orders
    (name, order_name, address, status, price)
    VALUES    ('$name', '$order_name', '$address', 'Pending', '$price')";

    mysqli_query($conn, $insert);
}

/* Clear cart after order placed */
mysqli_query($conn, "DELETE FROM cart");
?>

<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial;
    background:#0f0f0f;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.success-box{
    text-align:center;
    background:#1c1c1c;
    padding:30px 40px;
    border-radius:8px;
    border:1px solid #333;
}

.success-box h2{
    color:#ff9800;
}

.success-box a{
    display:inline-block;
    margin-top:15px;
    padding:12px 25px;
    background:#ff9800;
    color:#000;
    text-decoration:none;
    font-weight:bold;
    border-radius:5px;
    transition:0.3s;
}

.success-box a:hover{
    background:#fff;
}

@media(max-width:480px){
    .success-box{
        padding:25px 20px;
        margin:0 15px;
    }
}
</style>

<div class="success-box">
    <h2>Order placed successfully!</h2>
    <p>Your order has been submitted.</p>
    <a href="bill.php">View Bill</a>
</div>