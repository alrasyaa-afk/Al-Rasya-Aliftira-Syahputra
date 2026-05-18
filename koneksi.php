<?php
$conn = mysqli_connect("localhost", "root", "", "k_merch");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>