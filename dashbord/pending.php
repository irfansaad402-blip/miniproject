<div id="main-content">
    <h2>All Pending Orders</h2>



<?php
$conn = mysqli_connect("localhost", "root", "", "employee_db");

$sql = "SELECT id, name, order_name, address, status FROM orders";
$result = mysqli_query($conn, $sql);
?>
<style>
    body{
    margin:0;
    padding:0;
    font-family:Arial, sans-serif;
    background:#0f0f0f;
    color:white;
}


/* Main Content */
#main-content{
    margin-left:230px;
    padding:30px;
}

#main-content h2{
    color:#ffcc00;
    margin-bottom:20px;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:#1a1a1a;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 0 20px rgba(255,204,0,0.15);
}

th{
    background:#ffcc00;
    color:black;
    padding:15px;
    font-size:18px;
}

td{
    padding:15px;
    border-bottom:1px solid #333;
    text-align:center;
}

tr:hover{
    background:#2b2b2b;
    transition:0.3s;
}

/* Buttons */
a{
    text-decoration:none;
    color:#ffcc00;
    font-weight:bold;
}

a:hover{
    color:white;
}

/* Edit Button */


/* Responsive */
/* Sidebar */
.sidebar{
    width:230px;
    height:100vh;
    background:#111;
    position:fixed;
    top:0;
    left:0;
    border-right:3px solid #ffcc00;
    box-shadow:0 0 20px rgba(255,204,0,0.2);
    overflow-y:auto;
}

.sidebar h2{
    color:#ffcc00;
    text-align:center;
    padding:25px 10px;
    margin:0;
    font-size:24px;
    border-bottom:1px solid #333;
}

/* Menu Links */
.sidebar a{
    display:block;
    color:#fff;
    padding:15px 25px;
    text-decoration:none;
    font-size:16px;
    transition:0.3s;
    border-left:4px solid transparent;
}

.sidebar a:hover{
    background:#ffcc00;
    color:#000;
    border-left:4px solid #fff;
    padding-left:35px;
}

/* Active Page */
.sidebar a.active{
    background:#ffcc00;
    color:#000;
    border-left:4px solid #fff;
}

/* Main Content */
#main-content{
    margin-left:230px;
    padding:20px;
}

/* Mobile Responsive */
@media(max-width:768px){
    .sidebar{
        width:70px;
    }

    .sidebar h2{
        font-size:12px;
        padding:20px 5px;
    }

    .sidebar a{
        font-size:12px;
        text-align:center;
        padding:15px 5px;
    }

    .sidebar a:hover{
        padding-left:5px;
    }

    #main-content{
        margin-left:70px;
    }
}
</style>
</style>


<div class="sidebar">
    <h2>🍔 Admin Panel</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="order.php">📦 All Orders</a>
    <a href="pending.php">⏳ Pending Orders</a>

    <a href="logout2.php">🚪 Logout</a>
</div>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Order Name</th>
        <th>Address</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['order_name']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td><?php echo $row['status']; ?></td>
<td>
<a href="confirm.php?id=<?php echo $row['id']; ?>">Confirm</a>
                <a href="delete2.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
    </tr>
<?php } ?>

</table>





















