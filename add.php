<!DOCTYPE html>
<html>
<head>
  <title>Add Order</title>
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
        align-items: center;
        min-height: 100vh;
    }

    .form-container {
        max-width: 450px;
        width: 90%;
        background: #1c1c1c;
        padding: 30px;
        border-radius: 8px;
        border: 1px solid #333;
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #ff9800;
    }

    .form-container input[type="text"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 18px;
        background: #2a2a2a;
        border: 1px solid #444;
        color: #fff;
        border-radius: 5px;
        font-size: 14px;
    }

    .form-container input[type="text"]:focus {
        outline: none;
        border-color: #ff9800;
    }

    .form-container input[type="submit"] {
        width: 100%;
        padding: 12px;
        background: #ff9800;
        color: #000;
        border: none;
        border-radius: 5px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        margin-bottom: 12px;
    }

    .form-container input[type="submit"]:hover {
        background: #fff;
    }

    /* View Orders ko bhi button jaisa dikhane ke liye (HTML wahi rakha, sirf style) */
    .form-container a[href="confirm.php"] input[type="text"] {
        width: 100%;
        background: #333;
        color: #ff9800;
        text-align: center;
        cursor: pointer;
        border: 1px solid #ff9800;
        margin-bottom: 0;
        font-weight: bold;
    }

    .form-container a[href="confirm.php"] input[type="text"]:hover {
        background: #ff9800;
        color: #000;
    }

    .form-container a {
        text-decoration: none;
        display: block;
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
        }
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Add New Order</h2>

    <form action="insert.php" method="POST" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Name" required>
      <input type="text" name="address" placeholder="Address" required>
      <input type="text" name="order_name" placeholder="Order" required>
      <input type="text" name="phone" placeholder="Phone" required>

      <a href=""><input type="submit" value="Save"></a>
     
    </form>
  </div>

</body>
</html>