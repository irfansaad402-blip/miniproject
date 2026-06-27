<?php
$conn = mysqli_connect("localhost","root","","employee_db");

$id = $_GET['id'];

$query = "DELETE FROM orders WHERE id='$id'";

$result = mysqli_query($conn, $query);

if($result){
    header("Location:dashbord/order.php"); // apna page name lagao
    exit();
} else {
    echo "Delete failed";
}
?>