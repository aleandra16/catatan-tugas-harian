<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Tasky</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            font-family: 'Poppins', sans-serif;
        }

        .login-box{
            width: 350px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .logo{
            width: 80px;
        }

        .btn-purple{
            background: #6c5ce7;
            color: white;
        }

        .btn-purple:hover{
            background: #5a4bd1;
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="login-box text-center">

        <!-- LOGO -->
        <img src="assets/logo.png" class="logo mb-3">

        <h4 class="mb-1">Tasky</h4>
        <small class="text-muted">Catatan Tugas Harian</small>

        <hr>

        <!-- FORM -->
        <form method="POST" action="cek_login.php">

            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button class="btn btn-purple w-100">Login</button>

        </form>

        <!-- ERROR -->
        <?php if(isset($_GET['error'])){ ?>
            <div class="alert alert-danger mt-3">
                Username atau Password salah!
            </div>
        <?php } ?>

    </div>

</div>

</body>
</html>