<?php 
session_start(); 
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$query = "SELECT product.*, `list`.`girl_group` 
          FROM product 
          INNER JOIN `list` ON product.id_gg = `list`.id_gg"; 

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Merchandise - K-Merch ID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            position: relative;
            min-height: 100vh;
            z-index: 1; 
        }
        
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('img/bg24.jpg') no-repeat center center fixed;
            background-size: cover;
            filter: blur(4px) brightness(90%); 
            transform: scale(1.03);
            z-index: -1;
        }
        
        .navbar-katalog {
            background: url('img/header_nav.jpg'); 
            background-size: cover;
            background-position: center 28%; 
            padding: 60px 0; 
            border-bottom: 0px solid rgba(255,255,255,0.3);
        }

        .navbar-brand, .nav-info {
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
        }

        .header-banner {
            background: rgba(51, 51, 51, 0.2); 
            backdrop-filter: blur(4px);
            padding: 80px 0 50px 0;
            color: white;
            text-align: center;
        }

        .header-banner h1 {
            font-weight: 700;
            font-size: 3.5rem;
            text-shadow: 2px 4px 10px rgba(0,0,0,0.3);
        }

        .card-merch {
            border: none;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            transition: 0.3s;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .card-merch:hover { transform: translateY(-10px); }

        .img-wrapper {
            width: 100%;
            aspect-ratio: 1 / 1; 
            overflow: hidden;
        }

        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-group {
            background-color: #fce4ec;
            color: #ad1457;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .btn-checkout {
            display: block;
            text-decoration: none;
            text-align: center;
            background-color: #f06292;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px;
            width: 100%;
            transition: 0.3s;
        }

        .btn-checkout:hover {
            background-color: #29c809;
            transform: scale(1.02);
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-katalog shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="navbar-brand fw-bold fs-2">K-Merch ID Shop</span>
            <div class="nav-info text-white">
                <span>annyeonghaseyo, <strong><?= $_SESSION['username'] ?></strong></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm ms-3 rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <div class="header-banner">
        <div class="container">
            <h1>Merchandise K-Merch ID (AL)</h1>
        </div>
    </div>

    <div class="container mt-5 pb-5">
        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-merch h-100 p-2">
                    <div class="img-wrapper rounded-4 shadow-sm">
                        <img src="img/<?= $row['gambar'] ?>" alt="Produk">
                    </div>
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-1 text-dark"><?= $row['nama_product'] ?></h6>
                            <div class="mb-2">
                                <span class="badge-group"><?= $row['girl_group'] ?></span>
                            </div>
                            <p class="text-danger mb-3" style="font-weight: 800; font-size: 1.1rem;">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                        </div>
                        
                        <a href="checkout.php?id=<?= $row['kode_product'] ?>" class="btn-checkout">Checkout</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

</body>
</html>