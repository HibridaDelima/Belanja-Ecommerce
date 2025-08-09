<?php
session_start();
header('Content-Type: application/json');
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User belum login"]);
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $id_produk = $_GET['id'];

    // Cek apakah ini item custom (diawali 'CUSTOM-') atau item biasa
    if (strpos($id_produk, 'CUSTOM-') === 0) {
        // -------------------------
        // 1) Hapus item custom
        // -------------------------
        // Ambil ID custom (angka setelah 'CUSTOM-')
        $custom_id = substr($id_produk, 7);

        // Hapus dari custom_cart
        $deleteQuery = "DELETE FROM custom_cart 
                        WHERE user_id = '$user_id' 
                          AND id = '$custom_id'";
        mysqli_query($conn, $deleteQuery);
    } else {
        // -------------------------
        // 2) Hapus item biasa
        // -------------------------
        $deleteQuery = "DELETE FROM cart 
                        WHERE user_id = '$user_id' 
                          AND produk_id = '$id_produk'";
        mysqli_query($conn, $deleteQuery);
    }

    // Hitung ulang total belanja dari cart + custom_cart
    $totalBelanja = 0;

    // 1) Produk Biasa di cart
    $queryCart = "SELECT cart.jumlah, produk.harga 
                  FROM cart 
                  INNER JOIN produk ON cart.produk_id = produk.id 
                  WHERE cart.user_id = '$user_id'";
    $resultCart = mysqli_query($conn, $queryCart);
    if ($resultCart) {
        while ($row = mysqli_fetch_assoc($resultCart)) {
            $totalBelanja += $row['harga'] * $row['jumlah'];
        }
    }

    // 2) Produk Custom di custom_cart
    $queryCustom = "SELECT jumlah, total_harga 
                    FROM custom_cart
                    WHERE user_id = '$user_id'";
    $resultCustom = mysqli_query($conn, $queryCustom);
    if ($resultCustom) {
        while ($c = mysqli_fetch_assoc($resultCustom)) {
            // total_harga di custom_cart biasanya sudah harga * jumlah
            // Jika tidak, sesuaikan perhitungan
            $totalBelanja += $c['total_harga'];
        }
    }

    echo json_encode([
        "status" => "success",
        "id" => $id_produk,
        "total" => $totalBelanja
    ]);
    exit();
}

echo json_encode(["status" => "error"]);
exit();
?>
