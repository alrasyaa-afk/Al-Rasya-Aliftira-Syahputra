<?php 
session_start();
require 'koneksi.php';

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: katalog.php");
    }
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['login'] = true;
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        
        if ($row['role'] === 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: katalog.php");
        }
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - K-Merch ID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: #1a1a1a url('img/bg1.jpg') no-repeat center center fixed; 
            background-size: cover;
            filter: blur(8px) brightness(85%); 
            transform: scale(1.03); 
            z-index: -1; 
        }

        .card-login {
            width: 400px;
            padding: 2.5rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
        }

        .login-title {
            font-weight: 700;
            color: #333333;
            letter-spacing: 1px;
        }

        .form-label {
            font-weight: 700;
            color: #000000 !important;
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            background-color: #f1f5f9;
            border: none;
            color: #000000;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            border-color: #f06292;
            box-shadow: 0 0 0 0.2rem rgba(240, 98, 146, 0.15);
            background-color: #f1f5f9;
        }

        .btn-pink {
            background: linear-gradient(to right, #f06292, #ec407a);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
            margin-top: 10px;
        }

        .btn-pink:hover {
            background: linear-gradient(to right, #ec407a, #d81b60);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(240, 98, 146, 0.3);
            color: white;
        }

        .text-muted {
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="card card-login">
        <h2 class="text-center login-title mb-4">LOGIN</h2>
        
        <?php if($error != "") : ?>
            <div class="alert alert-danger py-2 text-center small"><?= $error; ?></div>
        <?php endif; ?>
        
        <form action="" method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" name="login" class="btn btn-pink">MASUK</button>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none" style="color: #f06292; font-weight: 600;">Daftar dulu</a></small>
        </div>
    </div>

</body>
</html>