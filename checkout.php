<?php 
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$produk_terpilih = null;
if (isset($_GET['id'])) {
    $id_produk = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM product WHERE kode_product = '$id_produk'");
    $produk_terpilih = mysqli_fetch_assoc($query);
}

if (isset($_POST['proses_checkout'])) {
    if ($produk_terpilih) {
        
        if ($produk_terpilih['stok'] <= 0) {
            echo "<script>
                    alert('Maaf, stok produk ini sudah habis!');
                    window.location='katalog.php';
                  </script>";
            exit;
        }

        $tanggal_transaksi = date('Y-m-d'); 
        $product_sold      = $produk_terpilih['kode_product'];
        $id_customer       = mysqli_real_escape_string($conn, $_SESSION['username']);
        $jumlah            = 1;
        $total_bayar       = $produk_terpilih['harga'] * $jumlah; 

        $insert_query = "INSERT INTO transaksi (tanggal_transaksi, product_sold, id_customer, jumlah, total_bayar) 
                         VALUES ('$tanggal_transaksi', '$product_sold', '$id_customer', '$jumlah', '$total_bayar')";
        
        if (mysqli_query($conn, $insert_query)) {
            
            mysqli_query($conn, "UPDATE product SET stok = stok - $jumlah WHERE kode_product = '$product_sold'");

            echo "<script>
                    alert('Pesananmu berhasil dibuat! Silakan tunggu konfirmasi admin.');
                    window.location='katalog.php';
                  </script>";
            exit;
        } else {
            echo "<div class='alert alert-danger m-3'><b>Error SQL:</b> " . mysqli_error($conn) . "</div>";
            exit;
        }
    } else {
        echo "<script>
                alert('Produk tidak ditemukan atau tidak valid!');
                window.location='katalog.php';
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan - K-Merch ID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('img/bg30.jpg') no-repeat center center fixed; 
            background-size: cover;
            filter: blur(4px) brightness(90%); 
            transform: scale(1.03); 
            z-index: -1; 
        }

        .card-checkout {
            width: 100%;
            max-width: 500px;
            padding: 2.5rem;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.96); 
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        .checkout-title {
            font-weight: 800;
            color: #000000;
            letter-spacing: 0.5px;
        }

        .form-label {
            font-weight: 700;
            color: #000000 !important;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px 15px;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #000000;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus, .form-select:focus {
            border-color: #f06292;
            box-shadow: 0 0 0 0.2rem rgba(240, 98, 146, 0.15);
            background-color: #f1f5f9;
        }

        .product-box {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 12px;
            border: 1px solid #e2e8f0;
        }

        .img-checkout {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn-checkout {
            background: linear-gradient(to right, #f06292, #ec407a);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .btn-checkout:hover {
            background: linear-gradient(to right, #ec407a, #d81b60);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(240, 98, 146, 0.3);
            color: white;
        }

        .btn-batal {
            color: #666666;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.85rem;
        }
        .btn-batal:hover {
            color: #f06292;
        }
    </style>
</head>
<body>

<div class="card card-checkout my-4">
    <div class="text-center mb-4">
        <h3 class="checkout-title mb-1">CHECKOUT</h3>
        <p class="text-muted small">Konfirmasi data pembelian merchandise kamu</p>
    </div>

    <div class="mb-4">
        <label class="form-label">Detail Produk</label>
        <div class="product-box d-flex align-items-center gap-3">
            <?php if ($produk_terpilih) : ?>
                <img src="img/<?= $produk_terpilih['gambar']; ?>" class="img-checkout" onerror="this.src='img/default.jpg';">
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.95rem;"><?= $produk_terpilih['nama_product']; ?></div>
                    <div class="fw-bold text-danger" style="font-size: 0.9rem;">Rp <?= number_format($produk_terpilih['harga'], 0, ',', '.'); ?></div>
                    <div class="text-muted small" style="font-size: 0.8rem;">Sisa Stok: <?= $produk_terpilih['stok']; ?> Pcs</div>
                </div>
            <?php else : ?>
                <img src="img/default.jpg" class="img-checkout" alt="Produk">
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.95rem;">Produk Tidak Memilih</div>
                    <div class="fw-bold text-danger" style="font-size: 0.9rem;">Rp 0</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <form action="" method="post">
        <div class="mb-3">
            <label class="form-label">ID / Nama Penerima</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['username']); ?>" readonly style="background-color: #e2e8f0; cursor: not-allowed;">
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor WhatsApp</label>
            <input type="number" name="no_hp" class="form-control" placeholder="Ex: 0812345678" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Lengkap Pengiriman</label>
            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan Alamat Rumah Anda" required></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Metode Pembayaran</label>
            <select name="metode" class="form-select" required>
                <option value="">-- Pilih Pembayaran --</option>
                <option value="Gopay">GOPAY</option>
                <option value="Ovo">OVO</option>
                <option value="Dana">DANA</option>
                <option value="QRIS">QRIS</option>
                <option value="Transfer Bank">Transfer Bank (BCA/Mandiri)</option>
            </select>
        </div>

        <div class="d-grid gap-2 text-center">
            <button type="submit" name="proses_checkout" class="btn btn-checkout">KONFIRMASI PESANAN</button>
            <a href="katalog.php" class="btn-batal mt-2">Batal & Kembali</a>
        </div>
    </form>
</div>

</body>
</html>