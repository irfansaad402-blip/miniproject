<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $conn = mysqli_connect("localhost", "root", "", "employee_db")
    or die("Connection Failed");

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $order_name = mysqli_real_escape_string($conn, $_POST['order_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $sql = "INSERT INTO customer (name, address, order_name, phone)
            VALUES ('$name', '$address', '$order_name', '$phone')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: welcome.php");
        exit();
    } else {
        die("Query Failed: " . mysqli_error($conn));
    }

  
}
?>
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4, #a18cd1, #fbc2eb);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-box {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(15px);
            padding: 40px 35px;
            width: 420px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            color: #222;
            transition: 0.3s;
        }

        .form-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .form-box h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group input {
            width: 90%;
            padding: 14px 45px 14px 15px;
            border: none;
            border-radius: 12px;
            background: rgba(255,255,255,0.6);
            font-size: 16px;
            transition: 0.3s;
        }

        .input-group input:focus {
            outline: none;
            background: rgba(255,255,255,0.85);
            box-shadow: 0 0 8px rgba(0,123,255,0.5);
        }

        .input-group label {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #555;
            font-size: 16px;
            pointer-events: none;
            transition: 0.3s;
            background: transparent;
            padding: 0 5px;
        }

        .input-group input:focus + label,
        .input-group input:not(:placeholder-shown) + label {
            top: -10px;
            left: 10px;
            font-size: 13px;
            color: #007bff;
            background: white;
            border-radius: 3px;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #666;
            font-size: 18px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 16px;
            font-size: 17px;
            font-weight: bold;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            background: linear-gradient(45deg, #36d1dc, #5b86e5);
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            transform: scale(1.05);
            opacity: 0.9;
            box-shadow: 0 5px 15px rgba(0,0,0,0.25);
        }

        @media(max-width:450px) {
            .form-box {
                width: 90%;
                padding: 35px 25px;
            }
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Add New Order</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <input type="text" name="name" placeholder=" " required>
                <label>Name</label>
            </div>
            <div class="input-group">
                <input type="text" name="address" placeholder=" " required>
                <label>Address</label>
            </div>
            <div class="input-group">
                <input type="text" name="phone" placeholder=" " required>
                <label>Phone</label>
            </div>
            <div class="input-group">
             Order: <input type="text" name="order_name" required>
                <label>Order Item</label>
            </div>
   
            <input type="submit" value="Save">
        </form>
    </div>
</body>
</html>