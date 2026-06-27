<!DOCTYPE html>
<html>
<head>
    <title>Login Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        *{
            box-sizing:border-box;
        }

        body{
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            margin:0;
            background:#0f0f0f;
            font-family:Arial;
            padding:20px;
        }

        .container{
            display:flex;
            gap:40px;
            flex-wrap:wrap;
            justify-content:center;
        }

        .card{
            width:250px;
            padding:30px;
            background:#1a1a1a;
            border:1px solid #ffcc00;
            border-radius:15px;
            box-shadow:0 0 20px rgba(255,204,0,0.2);
            text-align:center;
        }

        .card h2{
            margin-bottom:20px;
            color:#ffcc00;
        }

        .card a{
            text-decoration:none;
        }

        .btn{
            background:#ffcc00;
            color:#000;
            padding:12px 25px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
            font-weight:bold;
            width:100%;
            transition:0.3s;
        }

        .btn:hover{
            background:#fff;
            color:#000;
            box-shadow:0 0 10px rgba(255,204,0,0.6);
        }

        /* Tablet and below: cards stack vertically */
        @media(max-width:600px){
            .container{
                flex-direction:column;
                gap:20px;
                width:100%;
            }

            .card{
                width:100%;
                max-width:300px;
                margin:0 auto;
            }
        }

        /* Small phones: tighter padding */
        @media(max-width:400px){
            .card{
                padding:20px;
            }

            .card h2{
                font-size:18px;
            }

            .btn{
                padding:10px 20px;
                font-size:14px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card">
        <h2>User Login</h2>
        <a href="login.php">
            <button class="btn">Login as User</button>
        </a>
    </div>

    <div class="card">
        <h2>Admin Login</h2>
        <a href="dashbord/login2.php">
            <button class="btn">Login as Admin</button>
        </a>
    </div>

</div>

</body>
</html>