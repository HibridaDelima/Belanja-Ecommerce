<?php
session_start();
include 'koneksi.php'; // Koneksi ke database

// Pastikan user sudah login dan ada user_id di session
if (!isset($_SESSION['user_id'])) {
    // Redirect ke halaman login jika belum login
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Pastikan ada ID produk yang dikirim
if (isset($_GET['id'])) {
    $id_produk = $_GET['id'];

    // Cek apakah produk sudah ada di tabel cart untuk user tersebut
    $sql = "SELECT * FROM cart WHERE user_id = '$user_id' AND produk_id = '$id_produk'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Jika sudah ada, update jumlahnya (increment)
        $update = "UPDATE cart SET jumlah = jumlah + 1 WHERE user_id = '$user_id' AND produk_id = '$id_produk'";
        mysqli_query($conn, $update);
    } else {
        // Jika belum ada, insert data baru dengan jumlah 1
        $insert = "INSERT INTO cart (user_id, produk_id, jumlah) VALUES ('$user_id', '$id_produk', 1)";
        mysqli_query($conn, $insert);
    }

    // Redirect kembali ke index.php atau cart.php
    header("Location: cart.php");
    exit();
}
?>
