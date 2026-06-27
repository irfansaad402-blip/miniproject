<?php
session_start();

$conn = mysqli_connect("localhost","root","","employee_db");

$name = $_SESSION['user'];

$query = "SELECT * FROM orders WHERE name='$name' AND status='confirmed'";
$result = mysqli_query($conn, $query);

$grand_total = 0;
?>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial;
    background: #0f0f0f;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
    padding: 40px 15px;
}

.bill-container {
    width: 100%;
    max-width: 500px;
    background: #1c1c1c;
    padding: 25px;
    border-radius: 8px;
    border: 1px solid #333;
}

.bill-container h2 {
    text-align: center;
    color: #ff9800;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #1c1c1c;
}

th {
    background: #ff9800;
    color: #000;
    padding: 12px;
    text-align: center;
}

td {
    padding: 10px;
    border: 1px solid #333;
    text-align: center;
}

tr:hover {
    background: #2a2a2a;
}

h3 {
    text-align: center;
    color: #ff9800;
    margin-top: 20px;
}

.empty-msg {
    text-align: center;
    background: #1c1c1c;
    padding: 30px 25px;
    border-radius: 8px;
    border: 1px solid #333;
    color: #ddd;
    max-width: 400px;
}

@media (max-width: 480px) {
    .bill-container,
    .empty-msg {
        padding: 18px;
    }

    table {
        font-size: 0.9rem;
    }

    th, td {
        padding: 8px;
    }
}
</style>

<?php
if(mysqli_num_rows($result) > 0){

    echo "<div class='bill-container'>";
    echo "<h2>Bill</h2>";
    echo "<table>";
    echo "<tr><th>Order</th><th>Price</th></tr>";

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['order_name']."</td>";
        echo "<td>".$row['price']."</td>";
        echo "</tr>";

        $grand_total += $row['price'];
    }



echo "<h3>Grand Total: ".$grand_total."</h3>";


echo "</table>";

echo "<h3>Grand Total: ".$grand_total."</h3>";

echo '
<form action="paybill.php" method="post" style="margin-top:20px;">
    <button
        type="submit"
        style="
            width:100%;
            padding:14px;
            background:#ff9800;
            color:black;
            border:none;
            border-radius:5px;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
        ">
        Pay Bill
    </button>
</form>';

echo "</div>";




} else {
    echo "<div class='empty-msg'>Bill not available  (pending order)</div>";
}

?>


