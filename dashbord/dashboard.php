
   

 <?php
$conn = mysqli_connect("localhost","root","","employee_db");

$query = "SELECT * FROM customer";
$data = mysqli_query($conn, $query);
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#0f0f0f;
    color:#fff;
    overflow-x:hidden;
}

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
    padding-top:20px;
}

.sidebar h2{
    text-align:center;
    color:#ffcc00;
    margin-bottom:30px;
    border-bottom:1px solid #333;
    padding-bottom:20px;
}

.sidebar a{
    display:block;
    color:#fff;
    padding:15px 20px;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover{
    background:#ffcc00;
    color:#000;
    padding-left:30px;
}

/* Main Content */
.main-content{
    margin-left:230px;
    padding:30px;
}

/* Top Icons */
.circle{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:30px;
    justify-content: space-between;
}

.i{
    width:90px;
    height:90px;
    background:#ffcc00;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:35px;
    color:#000;
    box-shadow:0 0 15px rgba(255,204,0,0.5);
}

.i a{
    color:#000;
    text-decoration:none;
}

/* Cards */
#cardContainer{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.card{
    width:230px;
    background:#1a1a1a;
    border:1px solid #333;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 0 15px rgba(255,204,0,0.1);
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 0 25px rgba(255,204,0,0.4);
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.card-body h3{
    color:#ffcc00;
    margin-bottom:10px;
}

.card-body p{
    color:#ddd;
    font-size:16px;
}

/* Mobile Responsive */
@media(max-width:768px){

    .sidebar{
        width:70px;
    }

    .sidebar h2{
        font-size:12px;
    }

    .sidebar a{
        font-size:11px;
        text-align:center;
        padding:12px 5px;
    }

    .main-content{
        margin-left:70px;
        padding:15px;
    }

    .i{
        width:60px;
        height:60px;
        font-size:24px;
    }

    .card{
        width:100%;
    }
}

@media(max-width:480px){

    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

    .main-content{
        margin-left:0;
    }

    .circle{
        justify-content:center;
    }
}
</style>


<div class="sidebar">
    <h2>🍔 Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="order.php">📦 All Orders</a>
    <a href="pending.php">⏳ Pending Orders</a>

    <a href="logout2.php">🚪 Logout</a>
</div>

<div class="main-content">

    <div class="circle">
        <div class="i"><i class="fa-solid fa-burger"></i></div>
        <div class="i"><i class="fa-solid fa-pizza-slice"></i></div>
        <div class="i">🍝</div>
        <div class="i"><a href="im2.php">➕</a></div>
    </div>

    <div id="cardContainer" class="row ms-5">
    <?php
    $result = mysqli_query($conn,"SELECT * FROM products");
    while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="card" style="width:200px; margin:20px;">
            <img src="upload/<?php echo $row['image']; ?>" width="100%">
            <div class="card-body">
                <h3><?php echo $row['name']; ?></h3>
                <p>Price: <?php echo $row['price']; ?></p>
            </div>
        </div>
    <?php
    }
    ?>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>