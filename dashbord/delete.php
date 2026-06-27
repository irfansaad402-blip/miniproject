<?php
$conn = mysqli_connect("localhost","root","","employee_db");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM orders WHERE id=$id");

header("Location:order.php");
?>