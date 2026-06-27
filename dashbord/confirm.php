<?php
$conn = mysqli_connect("localhost","root","","employee_db");

$id = $_GET['id'];

mysqli_query($conn, "UPDATE orders SET status='confirmed' WHERE id=$id");

header("Location: dashboard.php");
?>