<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Kode untuk menampilkan dan mengupdate database users
// Misalnya, ambil data users dan tampilkan dalam tabel
include 'koneksi.php';

$stmt = $conn->prepare("SELECT * FROM users");
$stmt->execute();
$result = $stmt->get_result();

while ($user = $result->fetch_assoc()) {
    // Tampilkan data user
    echo "Name: " . $user['name'] . " - Email: " . $user['email'] . "<br>";
    // Tambahkan form untuk update jika diperlukan
}
$stmt->close();
?>