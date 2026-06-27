<?php
$conn = mysqli_connect("localhost","root","","employee_db");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("Location: welcome.php");
?>