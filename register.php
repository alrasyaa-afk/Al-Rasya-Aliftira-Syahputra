<?php 
session_start();
include 'koneksi.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);
    $role = 'customer';

    if (!empty($username) && !empty($password)) {
        $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek_user) > 0) {
            $error = "Username sudah terdaftar! Gunakan nama lain.";
        } else {
            $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
            if (mysqli_query($conn, $query)) {
                $success = "Akun berhasil dibuat! Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    } else {
        $error = "Username dan Password tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - K-Merch ID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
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
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('img/bg1.jpg') no-repeat center center fixed; 
            background-size: cover;
            filter: blur(8px) brightness(90%);
            transform: scale(1.03);
            z-index: -1;
        }

        .card-register {
            width: 400px;
            padding: 2.5rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .register-title {
            font-weight: 800;
            color: #333;
            letter-spacing: 1px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            color: #000;
        }

        .form-control:focus {
            border-color: #2ec4b6;
            box-shadow: 0 0 0 0.2rem rgba(46, 196, 182, 0.15);
        }

        .btn-green {
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
        }

        .btn-green:hover {
            background: linear-gradient(to right, #27ae60, #219653);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
            color: white;
        }
    </style>
</head>
<body>

    <div class="card card-register">
        <h2 class="text-center register-title mb-4">DAFTAR</h2>
        
        <?php if($error != "") : ?>
            <div class="alert alert-danger py-2 text-center small"><?= $error; ?></div>
        <?php endif; ?>

        <?php if($success != "") : ?>
            <div class="alert alert-success py-2 text-center small"><?= $success; ?></div>
        <?php endif; ?>
        
        <form action="" method="post">
            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Username Baru</label>
                <input type="text" name="username" class="form-control" placeholder="Buat username baru" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Buat password aman" required>
            </div>
            
            <button type="submit" name="register" class="btn btn-green">DAFTAR SEKARANG</button>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none" style="color: #27ae60; font-weight: 600;">Login di sini</a></small>
        </div>
    </div>

</body>
</html>