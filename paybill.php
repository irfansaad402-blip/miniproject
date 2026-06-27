
    <?php
    session_start();

    $conn = mysqli_connect("localhost","root","","employee_db");

    $name = $_SESSION['user'];

    /* Purana bill delete kar do */
mysqli_query($conn,
"UPDATE orders
 SET status='paid'
 WHERE name='$name'
 AND status='confirmed'");

    echo "
    <style>
    body{
        margin:0;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        background:#0f0f0f;
        color:white;
        font-family:Arial;
    }
    .box{
        background:#1c1c1c;
        padding:40px;
        border-radius:10px;
        text-align:center;
        border:1px solid #333;
    }
    h1{
        color:#ff9800;
    }
    a{
        text-decoration:none;
        color:#ff9800;
    }
    </style>

    <div class='box'>
        <h1>Thank You!</h1>
        <p>Your payment has been completed successfully.</p>
        <p>Thank you for your order.</p>
        <a href='welcome.php'>Go Back To Home</a>
    </div>
    ";
    ?>

