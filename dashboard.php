<?php 
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: katalog.php");
    exit;
}

$query_transaksi = "SELECT transaksi.*, product.nama_product 
                    FROM transaksi 
                    INNER JOIN product ON transaksi.product_sold = product.kode_product
                    ORDER BY transaksi.no_transaksi DESC";
$result_transaksi = mysqli_query($conn, $query_transaksi);

$query = "SELECT * FROM product"; 
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - K-Merch ID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%;
            background: url('img/bg33.jpg') no-repeat center center fixed;
            background-size: cover;
            filter: blur(4px) brightness(95%);
            transform: scale(1.02);
            z-index: -1; 
        }

        .navbar-custom {
            background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.6)), url('img/header-kpop.jpg');
            background-size: cover; 
            background-position: center; 
            padding: 50px 0; 
            border-bottom: 4px solid #f06292;
        }

        .navbar-brand-custom {
            color: #ffffff !important; 
            font-weight: 700; 
            font-size: 2.2rem; 
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
        }

        .table-container {
            background-color: rgba(255, 255, 255, 0.92); 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
            overflow: hidden;
        }

        .col-foto { width: 80px; }
        .col-kode { width: 80px; }
        .col-produk { width: 300px; } 
        .col-harga { width: 150px; }
        
        .table thead th { vertical-align: middle; text-align: center; }
        .img-produk { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; }
        
        .btn-pink { 
            background: linear-gradient(to right, #f06292, #ec407a);
            color: white; 
            border: none; 
            font-weight: 600; 
            border-radius: 10px; 
            transition: 0.3s;
        }
        .btn-pink:hover { 
            background: linear-gradient(to right, #ec407a, #d81b60);
            transform: translateY(-1px);
            color: white; 
        }
        
        .badge-group {
            background-color: #fce4ec; 
            color: #ad1457; 
            font-weight: 600; 
            padding: 2px 8px; 
            border-radius: 4px; 
            font-size: 0.7rem; 
            display: inline-block; 
            margin-top: 4px;
        }
        
        .text-kode { color: #000 !important; font-weight: 700; }
        
        .table-hover tbody tr:hover {
            background-color: rgba(240, 98, 146, 0.05) !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom shadow-sm mb-5">
        <div class="container text-center">
            <a class="navbar-brand navbar-brand-custom" href="#">Admin PT Seoul K-Merch ID</a>
            <div class="mt-2">
                <a href="logout.php" class="btn btn-sm btn-outline-light rounded-pill px-3">Logout (<?= $_SESSION['username'] ?>)</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        
        <div class="mb-5">
            <h2 class="fw-bold mb-3 text-white" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.3);">Transaksi Masuk</h2>
            <div class="table-container">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-danger">
                        <tr>
                            <th class="py-3" style="width: 90px;">No Trx</th>
                            <th>Tanggal</th>
                            <th>ID Customer</th>
                            <th class="text-start">Barang Belanjaan</th>
                            <th>Jumlah</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result_transaksi) > 0) : ?>
                            <?php while($trx = mysqli_fetch_assoc($result_transaksi)) : ?>
                            <tr>
                                <td class="text-center fw-bold text-dark">#<?= $trx['no_transaksi'] ?></td>
                                <td class="text-center text-dark"><?= date('d-m-Y', strtotime($trx['tanggal_transaksi'])) ?></td>
                                <td class="text-center fw-bold text-dark"><?= $trx['id_customer'] ?></td>
                                <td class="fw-bold text-primary"><?= $trx['nama_product'] ?></td>
                                <td class="text-center text-dark"><?= $trx['jumlah'] ?> Pcs</td>
                                <td class="text-center fw-bold text-danger">Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi pembelian masuk.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <hr class="text-white my-5" style="opacity: 0.3;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0 text-white" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.3);">Merchandise</h2>
            <a href="tambah.php" class="btn btn-pink shadow-sm px-4 py-2">+ Tambah Produk</a>
        </div>

        <div class="table-container">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 col-foto">Foto</th>
                        <th class="col-kode">Kode</th>
                        <th class="text-start col-produk">Produk</th> 
                        <th class="col-harga">Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td class="text-center">
                            <img src="img/<?= $row['gambar'] ?>" class="img-produk">
                        </td>
                        <td class="text-center text-kode"><?= $row["kode_product"] ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?= $row["nama_product"] ?></div>
                            <div class="badge-group"><?= $row["id_gg"] ?></div> 
                        </td>
                        <td class="text-center fw-bold text-dark">Rp <?= number_format($row["harga"], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <span class="badge bg-success rounded-pill px-3"><?= $row["stok"] ?> Pcs</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="edit.php?id=<?= $row['kode_product'] ?>" class="btn btn-warning btn-sm fw-bold me-1 px-3" style="border-radius: 6px;">Edit</a>
                                <a href="hapus.php?id=<?= $row['kode_product'] ?>" class="btn btn-danger btn-sm fw-bold px-3" style="border-radius: 6px;" onclick="return confirm('Hapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>