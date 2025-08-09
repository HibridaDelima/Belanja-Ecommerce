<?php
session_start();
include 'koneksi.php'; // Pastikan path koneksi benar

// Cek user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

if (isset($_POST['submit_custom'])) {
    // Ambil data form
    $jenis = $_POST['jenis'];
    $warna = $_POST['warna'];
    $ukuran = $_POST['ukuran'];
    $keterangan = $_POST['keterangan'];

    // Ambil jumlah dari user
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;
    if ($jumlah < 1) $jumlah = 1;

    // Tentukan harga berdasarkan jenis
    if ($jenis === 'jas') {
        $harga = 500000;
    } else if ($jenis === 'rompi') {
        $harga = 350000;
    } else if ($jenis === 'dasi') {
        $harga = 50000;
    } else {
        $harga = 0;
    }

    // Tangani upload gambar (opsional)
    $gambar = "";
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $namaFile = $_FILES['gambar']['name'];
        $tmpFile = $_FILES['gambar']['tmp_name'];
        $folderTujuan = "images/"; // Pastikan folder images/ ada & writable

        // Biar nama file unik
        $namaBaru = time() . "_" . $namaFile;
        move_uploaded_file($tmpFile, $folderTujuan . $namaBaru);
        $gambar = $namaBaru;
    }

    // Hitung total harga custom
    $total_harga = $harga * $jumlah;

    // Simpan item custom ke tabel custom_cart
    $sql = "INSERT INTO custom_cart 
            (user_id, jenis, warna, ukuran, keterangan, harga, jumlah, total_harga, gambar, created_at)
            VALUES 
            ('$user_id', '$jenis', '$warna', '$ukuran', '$keterangan', '$harga', '$jumlah', '$total_harga', '$gambar', NOW())";
    mysqli_query($conn, $sql);

    // Redirect ke cart.php setelah item custom ditambahkan
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Custom Produk | Zivpassen</title>
    <!-- Google Fonts untuk nuansa mewah -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <!-- FontAwesome untuk ikon aksesoris -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reset & Base */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg,rgb(221, 206, 139),rgb(187, 161, 91),rgb(104, 79, 12));
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            color: #343a40;
            background-attachment: fixed;
        }
        a { text-decoration: none; }

        /* Navbar dengan tampilan transparan */
        .navbar {
            width: 100%;
            padding: 20px 40px;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }
        .navbar .brand {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            font-size: 2rem;
            letter-spacing: 2px;
        }
        .navbar ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }
        .navbar ul li {
            font-size: 1.1rem;
        }
        .navbar ul li a {
            color: #fff;
            padding: 8px 15px;
            transition: background 0.3s ease, color 0.3s ease;
            border-radius: 5px;
        }
        .navbar ul li a:hover {
            background: #d4af37;
            color: #000;
        }

        /* Container utama dengan efek glassmorphism dan lebar diperbesar */
        .container {
            max-width: 900px;
            margin: 120px auto;
            background: rgba(255, 235, 191, 0.83);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #2c2c2c;
        }
        p {
            text-align: center;
            margin-bottom: 30px;
            color: #555;
            font-size: 1.1rem;
        }

        /* Form styling */
        form { margin-top: 20px; }
        label {
            font-weight: 600;
            color: #444;
            display: block;
            margin-bottom: 8px;
        }
        input[type="text"], select, textarea, input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s ease;
        }
        input[type="text"]:focus, select:focus, textarea:focus, input[type="number"]:focus {
            border-color: #d4af37;
            outline: none;
        }
        textarea { resize: vertical; }
        .file-input { margin-bottom: 20px; }

        /* Tombol Submit */
        .btn-custom {
            width: 100%;
            background: #d4af37;
            color: #fff;
            border-radius: 30px;
            padding: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-custom:hover {
            background: #b5942d;
        }

        /* Section Aksesoris Elegan */
        .accessories {
            margin-top: 40px;
            text-align: center;
        }
        .accessories h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #2c2c2c;
            margin-bottom: 20px;
        }
        .accessories .icons {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .accessories .icons div {
            background: rgba(212, 175, 55, 0.15);
            border-radius: 50%;
            width: 80px;
            height: 80px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background 0.3s ease;
        }
        .accessories .icons div:hover {
            background: rgba(212, 175, 55, 0.4);
        }
        .accessories .icons i {
            font-size: 2rem;
            color: #d4af37;
        }

        @media (max-width: 768px) {
            .container {
                margin: 100px 20px;
                padding: 30px;
            }
            .navbar { flex-direction: column; gap: 10px; }
            .navbar ul { gap: 15px; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="brand">Zivpassen</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Shop</a></li>
        </ul>
    </nav>
    <!-- Container utama -->
    <div class="container">
        <h1>Custom Produk</h1>
        <p>Pilih jenis produk (Jas, Rompi, Dasi), isi detail, unggah gambar (opsional), dan tentukan jumlah.</p>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="jenis">Jenis Produk:</label>
            <select name="jenis" id="jenis" required>
                <option value="jas">Jas (Rp 500.000)</option>
                <option value="rompi">Rompi (Rp 350.000)</option>
                <option value="dasi">Dasi (Rp 50.000)</option>
            </select>
            <label for="warna">Warna:</label>
            <input type="text" name="warna" id="warna" placeholder="Contoh: Hitam, Navy, dsb." required>
            <label for="ukuran">Ukuran:</label>
            <select name="ukuran" id="ukuran" required>
                <option value="S">S</option>
                <option value="M">M</option>
                <option value="L">L</option>
                <option value="XL">XL</option>
            </select>
            <label for="keterangan">Keterangan (opsional):</label>
            <textarea name="keterangan" id="keterangan" rows="3" placeholder="Misal: Bordir nama, model slim fit, dsb."></textarea>
            <label for="jumlah">Jumlah:</label>
            <input type="number" name="jumlah" id="jumlah" min="1" value="1" required>
            <label for="gambar">Upload Gambar (opsional):</label>
            <input type="file" class="file-input" id="gambar" name="gambar">
            <button type="submit" name="submit_custom" class="btn-custom">Tambahkan ke Keranjang</button>
        </form>
        
        <!-- Section Aksesoris Elegan -->
        <div class="accessories">
            <h2>Detail Eksklusif</h2>
            <div class="icons">
                <div><i class="fa-solid fa-gem"></i></div>
                <div><i class="fa-solid fa-crown"></i></div>
                <div><i class="fa-solid fa-tshirt"></i></div>
                <div><i class="fa-solid fa-briefcase"></i></div>
            </div>
        </div>
    </div>
</body>
</html>
