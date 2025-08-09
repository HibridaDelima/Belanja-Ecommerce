<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// 1) Ambil item biasa dari tabel cart
$queryCart = "SELECT cart.*, produk.harga AS harga_produk
              FROM cart
              INNER JOIN produk ON cart.produk_id = produk.id
              WHERE cart.user_id = '$user_id'";
$resultCart = mysqli_query($conn, $queryCart);

// 2) Ambil item custom dari tabel custom_cart
$queryCustom = "SELECT * FROM custom_cart WHERE user_id = '$user_id'";
$resultCustom = mysqli_query($conn, $queryCustom);

// Cek apakah ada item di cart biasa atau cart custom
$cartExists = ($resultCart && mysqli_num_rows($resultCart) > 0);
$customExists = ($resultCustom && mysqli_num_rows($resultCustom) > 0);

if (!$cartExists && !$customExists) {
    echo "<script>alert('Keranjang masih kosong!'); window.location = 'index.php';</script>";
    exit();
}

// Buat pesanan
$tanggal_pemesanan = date("Y-m-d H:i:s");
mysqli_query($conn, "INSERT INTO pesanan (user_id, tanggal_pemesanan) 
                    VALUES ('$user_id', '$tanggal_pemesanan')");
$id_pesanan = mysqli_insert_id($conn);

// =======================
// Proses item biasa -> detail_pesanan
// =======================
if ($cartExists) {
    while ($row = mysqli_fetch_assoc($resultCart)) {
        $id_produk   = $row['produk_id'];
        $jumlah      = $row['jumlah'];
        $harga       = $row['harga_produk'];
        $total_harga = $harga * $jumlah;

        // Masukkan ke detail_pesanan
        $insertDetail = "INSERT INTO detail_pesanan (id_pesanan, user_id, id_produk, jumlah, total_harga)
                         VALUES ('$id_pesanan', '$user_id', '$id_produk', '$jumlah', '$total_harga')";
        mysqli_query($conn, $insertDetail);
    }
}

// =======================
// Hapus item dari cart & custom_cart
// =======================
mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");
//mysqli_query($conn, "DELETE FROM custom_cart WHERE user_id = '$user_id'");

echo "<script>alert('Pesanan berhasil dibuat!'); window.location = 'index.php';</script>";
?>
