<?php 
    include 'koneksi.php';
    if(isset($_GET["id"])){
        $id = $_GET["id"];
        $sql = "DELETE FROM product WHERE kode_product = '$id'";
        if(mysqli_query($conn, $sql)){
            header("Location: dashboard.php");
        } else {
            echo "<script>alert('Gagal! Produk masih terkait data lain.'); window.location='dashboard.php';</script>";
        }
    }
?>