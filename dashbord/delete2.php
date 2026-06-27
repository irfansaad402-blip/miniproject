<?php
$conn = mysqli_connect("localhost","root","","employee_db");

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $query = "DELETE FROM orders WHERE id=$id";

    if(mysqli_query($conn, $query)){
        header("Location: pending.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>