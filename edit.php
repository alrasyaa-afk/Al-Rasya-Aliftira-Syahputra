<?php 
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}
$id = mysqli_real_escape_string($conn, $_GET['id']);

$query_product = mysqli_query($conn, "SELECT * FROM product WHERE kode_product = '$id'");
$product = mysqli_fetch_assoc($query_product);

if (!$product) {
    echo "<script>alert('Data produk tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit;
}

$query_gg = mysqli_query($conn, "SELECT * FROM list");

if (isset($_POST["update"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $harga = $_POST["harga"];
    $stok = $_POST["stok"];
    $id_gg = $_POST["id_gg"];
    
    $gambar_lama = $product['gambar'];
    
    if ($_FILES['gambar']['error'] === 0) {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = $id . "." . $ekstensi;

        if (move_uploaded_file($tmp_name, 'img/' . $nama_baru)) {
            $gambar_final = $nama_baru;
        } else {
            $gambar_final = $gambar_lama;
        }
    } else {
        $gambar_final = $gambar_lama;
    }

    $query_update = "UPDATE product SET 
                        nama_product = '$nama', 
                        harga = '$harga', 
                        stok = '$stok', 
                        id_gg = '$id_gg', 
                        gambar = '$gambar_final' 
                     WHERE kode_product = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Data Produk Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
        exit;
    } else {
        echo "Error SQL: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - K-Merch</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 20px;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('img/bg28.jpg') no-repeat center center fixed;
            background-size: cover;
            filter: blur(4px) brightness(90%); 
            transform: scale(1.03); 
            z-index: -1; 
        }

        .card-form { 
            border-radius: 25px; 
            border: none; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.95); 
            width: 100%; 
            max-width: 400px; 
        }

        h3 { 
            color: #000000 !important; 
            font-weight: 700; 
        }

        .form-label { 
            color: #000000 !important; 
            font-weight: 600; 
            font-size: 0.9rem; 
        }

        .text-muted {
            color: #333333 !important;
        }

        .form-control, .form-select {
            border-radius: 12px; 
            padding: 10px 12px;
            border: 1px solid #cccccc; 
            background-color: #ffffff;
            color: #000000;
        }

        .form-control:focus, .form-select:focus {
            border-color: #f06292;
            box-shadow: 0 0 0 0.2rem rgba(240, 98, 146, 0.15);
            outline: none;
        }

        .img-preview {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .btn-submit { 
            background: linear-gradient(to right, #f06292, #ec407a);
            color: white; 
            border-radius: 12px; 
            padding: 12px;
            font-weight: 700; 
            border: none; 
            transition: 0.3s;
        }

        .btn-submit:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(240, 98, 146, 0.3); 
            color: white;
        }

        .btn-back { 
            color: #444444; 
            text-decoration: none; 
            font-size: 0.85rem; 
            font-weight: 600; 
        }
        
        .btn-back:hover { 
            color: #f06292; 
        }
    </style>
</head>
<body>

<div class="card card-form p-4">
    <div class="text-center mb-4">
        <h3 class="mb-1">Edit Produk</h3>
        <p class="text-muted small">Kode Produk: <strong><?= $product['kode_product']; ?></strong></p>
    </div>
    
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Produk/Album</label>
            <input type="text" name="nama" class="form-control" value="<?= $product['nama_product']; ?>" required>
        </div>

        <div class="row">
            <div class="col-7 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?= $product['harga']; ?>" required>
            </div>
            <div class="col-5 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $product['stok']; ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Pilih Girl Group</label>
            <select name="id_gg" class="form-select" required>
                <option value="">-- Pilih Group --</option>
                <?php while($row = mysqli_fetch_assoc($query_gg)) : ?>
                    <option value="<?= $row['id_gg']; ?>" <?= ($row['id_gg'] == $product['id_gg']) ? 'selected' : ''; ?>>
                        <?= $row['girl_group']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label d-block">Foto Produk</label>
            <div class="d-flex align-items-center gap-3 mb-2">
                <img src="img/<?= $product['gambar']; ?>" alt="Foto Sekarang" class="img-preview">
                <div class="small text-muted">Foto saat ini aktif di katalog.</div>
            </div>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">*Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="update" class="btn btn-submit">Update Data</button>
            <div class="text-center mt-2">
                <a href="dashboard.php" class="btn-back">Batal & Kembali</a>
            </div>
        </div>
    </form>
</div>

</body>
</html>