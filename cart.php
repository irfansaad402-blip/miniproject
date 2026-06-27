<?php
$conn = mysqli_connect("localhost","root","","employee_db");

$item_name = $_GET['item_name'];
$price = $_GET['price'];
$quantity = 1;

/* check item exists */
$check = "SELECT * FROM cart WHERE item_name='$item_name'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0) {

    // update quantity
    $update = "UPDATE cart 
               SET quantity = quantity + 1 
               WHERE item_name='$item_name'";

    mysqli_query($conn, $update);

} else {

    // insert new item
    $insert = "INSERT INTO cart (item_name, price, quantity)
               VALUES ('$item_name', '$price', '$quantity')";

    mysqli_query($conn, $insert);
}

header("Location: admin.php");
exit();
?>