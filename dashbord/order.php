<div id="main-content">
    <h2>All Orders</h2>

<?php
$conn = mysqli_connect("localhost","root","","employee_db");

$data = mysqli_query($conn, "SELECT * FROM orders");
?>

<style>
body{
    margin:0;
    padding:0;
    font-family:Arial, sans-serif;
    background:#0f0f0f;
    color:white;
}

/* Sidebar */
.sidebar{
    width:230px;
    height:100vh;
    background:#111;
    position:fixed;
    left:0;
    top:0;
    border-right:3px solid #ffcc00;
    box-shadow:0 0 20px rgba(255,204,0,0.2);
    overflow-y:auto;
}

.sidebar h2{
    text-align:center;
    color:#ffcc00;
    padding:20px 0;
    margin:0;
    border-bottom:1px solid #333;
    font-size:24px;
}

.sidebar a{
    display:block;
    padding:15px 20px;
    color:white;
    text-decoration:none;
    transition:0.3s;
    border-left:4px solid transparent;
    font-size:16px;
}

.sidebar a:hover{
    background:#ffcc00;
    color:black;
    border-left:4px solid white;
    padding-left:30px;
}

.sidebar a.active{
    background:#ffcc00;
    color:#000;
    border-left:4px solid #fff;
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

/* Table wrapper - allows horizontal scroll on small screens instead of breaking layout */
.table-wrapper{
    width:100%;
    overflow-x:auto;
    border-radius:15px;
    box-shadow:0 0 20px rgba(255,204,0,0.15);
}

table{
    width:100%;
    min-width:700px; /* keeps columns from crushing together; wrapper scrolls instead */
    border-collapse:collapse;
    background:#1a1a1a;
}

th{
    background:#ffcc00;
    color:black;
    padding:15px;
    font-size:18px;
    white-space:nowrap;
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

a{
    text-decoration:none;
    color:#ffcc00;
    font-weight:bold;
}

a:hover{
    color:white;
}

.edit-btn{
    background:#ffcc00;
    color:black;
    padding:8px 15px;
    border-radius:5px;
    text-decoration:none;
    display:inline-block;
    margin:2px;
}

.delete-btn{
    background:#ff4444;
    color:white;
    padding:8px 15px;
    border-radius:5px;
    text-decoration:none;
    display:inline-block;
    margin:2px;
}

.delete-btn:hover{
    background:#ff0000;
}

/* Tablet */
@media(max-width:992px){
    .sidebar{
        width:180px;
    }
    .sidebar h2{
        font-size:18px;
    }
    .sidebar a{
        font-size:14px;
        padding:12px 15px;
    }
    #main-content{
        margin-left:180px;
        padding:20px;
    }
}

/* Mobile - sidebar shrinks to icon-only strip */
@media(max-width:768px){
    .sidebar{
        width:70px;
    }
    .sidebar h2{
        font-size:12px;
        padding:20px 5px;
    }
    .sidebar a{
        font-size:11px;
        text-align:center;
        padding:15px 5px;
    }
    .sidebar a:hover{
        padding-left:5px;
    }
    #main-content{
        margin-left:70px;
        padding:15px;
    }
    #main-content h2{
        font-size:20px;
    }
    th, td{
        padding:10px;
        font-size:14px;
    }
}

/* Very small phones */
@media(max-width:480px){
    #main-content{
        padding:10px;
    }
    th, td{
        padding:8px;
        font-size:12px;
    }
    .edit-btn, .delete-btn{
        padding:6px 10px;
        font-size:12px;
    }
}
</style>

<div class="sidebar">
    <h2>🍔 Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="order.php" class="active">📦 All Orders</a>
    <a href="pending.php">⏳ Pending Orders</a>

    <a href="logout2.php">🚪 Logout</a>
</div>

<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Order</th>
         
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php
        if(mysqli_num_rows($data) > 0){
            while($row = mysqli_fetch_assoc($data)){
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['order_name']; ?></td>
           
            <td><?php echo $row['status']; ?></td>
            <td>
               
                <a class="delete-btn" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
        </tr>
        <?php } } else { ?>
        <tr>
            <td colspan="7">No orders found</td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

</div>