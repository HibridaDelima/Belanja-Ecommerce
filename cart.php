<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1) Ambil item biasa dari tabel cart
$queryCart = "
    SELECT cart.id AS cart_id,
           cart.produk_id,
           cart.jumlah,
           produk.nama,
           produk.harga,
           produk.gambar,
           'biasa' AS tipe_item
    FROM cart
    INNER JOIN produk ON cart.produk_id = produk.id
    WHERE cart.user_id = '$user_id'
";
$resultCart = mysqli_query($conn, $queryCart);

$cartItems = [];
while ($row = mysqli_fetch_assoc($resultCart)) {
    // Hitung subtotal
    $row['subtotal'] = $row['harga'] * $row['jumlah'];
    $cartItems[] = $row;
}

// 2) Ambil item custom dari tabel custom_cart
$queryCustom = "
    SELECT custom_cart.id AS custom_id,
           custom_cart.jenis,
           custom_cart.warna,
           custom_cart.ukuran,
           custom_cart.keterangan,
           custom_cart.harga,
           custom_cart.jumlah,
           custom_cart.total_harga,
           custom_cart.gambar,
           'custom' AS tipe_item
    FROM custom_cart
    WHERE custom_cart.user_id = '$user_id'
";
$resultCustom = mysqli_query($conn, $queryCustom);

if ($resultCustom && mysqli_num_rows($resultCustom) > 0) {
    while ($row = mysqli_fetch_assoc($resultCustom)) {
        // Buat kolom 'produk_id' unik, misal "CUSTOM-<id>"
        $row['produk_id'] = 'CUSTOM-' . $row['custom_id'];
        
        // Nama produk
        $row['nama'] = 'Custom ' . ucfirst($row['jenis']);
        
        // Subtotal item custom
        $row['subtotal'] = $row['total_harga'];

        // Pastikan gambar punya path benar
        if (!empty($row['gambar'])) {
            $row['gambar'] = 'images/' . $row['gambar'];
        } else {
            $row['gambar'] = 'images/default.png';
        }

        $cartItems[] = $row;
    }
}

// Hitung total belanja
$totalBelanja = 0;
foreach ($cartItems as $item) {
    $totalBelanja += $item['subtotal'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="stylecart.css">
    <script defer src="cart.js"></script>
</head>
<body>

<div class="container">
    <!-- Sidebar Kategori -->
    <aside class="sidebar">
        <h3>Kategori</h3>
        <ul>
            <li><a href="index.php" class="home-btn">Home</a></li>
            <li><a href="?kategori=semua">Semua</a></li>
            <li><a href="?kategori=jas">Jas</a></li>
            <li><a href="?kategori=rompi">Rompi</a></li>
            <li><a href="?kategori=dasi">Dasi</a></li>
        </ul>
    </aside>

    <!-- Produk -->
    <section class="produk-container">
        <h2>Daftar Produk</h2>

        <!-- Form Pencarian -->
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Cari produk..." 
                   value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button type="submit">Cari</button>
        </form>

        <div class="produk-list">
            <?php
            // Filter pencarian
            $where = [];
            if (isset($_GET['kategori']) && $_GET['kategori'] != 'semua') {
                $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
                $where[] = "kategori='$kategori'";
            }

            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $search = mysqli_real_escape_string($conn, $_GET['search']);
                $where[] = "nama LIKE '%$search%'";
            }

            $queryProduk = "SELECT * FROM produk";
            if (!empty($where)) {
                $queryProduk .= " WHERE " . implode(" AND ", $where);
            }

            $resultProduk = mysqli_query($conn, $queryProduk);
            if (!$resultProduk) {
                die("Query Error: " . mysqli_error($conn));
            }

            while ($row = mysqli_fetch_assoc($resultProduk)) {
            ?>
                <div class="produk-item">
                    <img src="<?php echo $row['gambar']; ?>" 
                         alt="<?php echo $row['nama']; ?>" 
                         onerror="this.style.display='none'">
                    <h3><?php echo $row['nama']; ?></h3>
                    <p class="deskripsi">
                        <?php echo substr($row['ukuran'], 0, 100); ?>...
                    </p>
                    <p>IDR <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>

                    <!-- Tombol Tambah ke Keranjang -->
                    <a href="addcart.php?id=<?php echo $row['id']; ?>" 
                       class="tambah-keranjang">
                       Tambah ke Keranjang
                    </a>
                </div>
            <?php } ?>
        </div>
    </section>
</div>

<!-- Ikon Keranjang -->
<div class="cart-icon" onclick="toggleCart()">
    <img src="images/keranjang.png" alt="Keranjang" width="30">
    <!-- Jumlah total item di keranjang -->
    <span id="cart-count">
        <?php
        // Hitung total item
        $count = 0;
        foreach ($cartItems as $item) {
            $count += $item['jumlah'];
        }
        echo $count;
        ?>
    </span>
</div>

<!-- Sidebar Keranjang -->
<div id="cart-sidebar" class="cart-closed">
    <div class="cart-header">
        <h2>Keranjang</h2>
        <button class="close-btn" onclick="toggleCart()">✖</button>
    </div>

    <!-- List item keranjang -->
    <div class="cart-items" id="cart-items">
        <?php foreach ($cartItems as $item): ?>
        <div class="cart-item" data-id="<?= $item['produk_id']; ?>">
            <a href="#">
                <img src="<?= htmlspecialchars($item['gambar']); ?>" 
                     alt="<?= htmlspecialchars($item['nama']); ?>" 
                     width="60" height="60" 
                     onerror="this.style.display='none'">
            </a>
            <div class="cart-details">
                <p class="product-name"><?= htmlspecialchars($item['nama']); ?></p>
                <p class="product-price">
                    Rp <?= number_format($item['harga'], 0, ',', '.'); ?>
                </p>
                <div class="quantity">
                    <button class="btn-update" data-id="<?= $item['produk_id']; ?>" data-action="kurang">-</button>
                    <span class="jumlah"><?= $item['jumlah']; ?></span>
                    <button class="btn-update" data-id="<?= $item['produk_id']; ?>" data-action="tambah">+</button>
                </div>
            </div>
            <!-- Tombol Hapus -->
            <a href="#" class="remove-btn" data-id="<?= $item['produk_id']; ?>">Hapus</a>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Footer Keranjang -->
    <div class="cart-footer">
        <p>Total: 
            <span id="total-harga">
                Rp <?= number_format($totalBelanja, 0, ',', '.'); ?>
            </span>
        </p>
        <a href="checkout.php" class="checkout-btn">Checkout</a>
        <a href="custom_cart.php" class="continue-btn">Custom Produk</a>
    </div>
</div>

</body>
</html>
