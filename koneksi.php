<?php
$host = "localhost"; // Server MySQL (default: localhost)
$user = "root"; // Username MySQL (default: root)
$pass = ""; // Password MySQL (kosong jika pakai XAMPP)
$dbname = "belanja"; // Nama database yang sudah dibuat

// Buat koneksi ke database
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
