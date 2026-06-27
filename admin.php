

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial;
    background: #0f0f0f;
    color: #fff;
    padding: 30px 15px;
}

table {
    width: 80%;
    max-width: 800px;
    margin: 0 auto;
    border-collapse: collapse;
    background: #1c1c1c;
    border: 1px solid #333;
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

td a {
    color: #ff9800;
    text-decoration: none;
    font-weight: bold;
    font-size: 16px;
}

td a:hover {
    color: #fff;
}

/* Grand Total row */
tr td[colspan] {
    background: #2a2a2a;
    color: #ff9800;
    font-size: 16px;
    text-align: right;
    padding-right: 20px;
}

tr td[colspan="2"] {
    text-align: center;
    padding-right: 10px;
}

/* Place Order button */
a[href="checkout.php"] {
    display: block;
    width: 80%;
    max-width: 800px;
    margin: 25px auto 0;
    text-decoration: none;
}

a[href="checkout.php"] button {
    width: 100%;
    padding: 14px;
    background: #ff9800;
    color: #000;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

a[href="checkout.php"] button:hover {
    background: #fff;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    table {
        width: 100%;
        font-size: 0.9rem;
    }

    a[href="checkout.php"] {
        width: 100%;
    }
}

@media (max-width: 480px) {
    table, thead, tbody, tr {
        display: block;
        width: 100%;
    }

    tr {
        margin-bottom: 12px;
        border: 1px solid #333;
    }

    th {
        display: none;
    }

    td {
        display: flex;
        justify-content: space-between;
        text-align: right;
        border: none;
        border-bottom: 1px solid #2a2a2a;
    }

    td:last-child {
        border-bottom: none;
    }

    /* Grand total row mobile pe alag dikhana */
    tr td[colspan="3"],
    tr td[colspan="2"] {
        display: flex;
        justify-content: center;
    }
}
</style>

<?php
$conn = mysqli_connect("localhost", "root", "", "employee_db");

$sql = "SELECT id, item_name, price, quantity FROM cart";
$result = mysqli_query($conn, $sql);

?>

<table border="1" cellpadding="10">
    <tr>
        <th>Item Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Actions</th>
    </tr>

    <?php 
    $grand_total = 0;

    while($row = mysqli_fetch_assoc($result)) { 

        $total = $row['price'] * $row['quantity'];
        $grand_total += $total;
    ?>
    
    <tr>
        <td><?php echo $row['item_name']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td><?php echo $total; ?></td>

        <td>
            <a href="edit2.php?id=<?php echo $row['id']; ?>">🖌</a>
            |
            <a href="delete3.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?')">delete</a>
        </td>
    </tr>

    <?php } ?>

    <!-- Grand Total Row -->
    <tr>
        <td colspan="3"><b>Grand Total</b></td>
        <td colspan="2"><b><?php echo $grand_total; ?></b></td>
    </tr>

</table>

<a href="checkout.php">
    <button>Place Order</button>
</a>