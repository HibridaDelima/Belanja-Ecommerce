<?php
session_start();
include 'koneksi.php'; // Pastikan path benar

// Ambil data produk dari DB
$products = [];
$sql = "SELECT * FROM produk";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Susun data agar konsisten dengan front-end
        // 'id','nama','harga','gambar','deskripsi'
        $products[] = [
            'id'       => $row['id'],
            'nama'     => $row['nama'],
            'harga'    => (int)$row['harga'],
            'gambar'   => $row['gambar'],
            'ukuran'=> $row['ukuran']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Modern Wishlist</title>
  <style>
    /* Reset & Base */
    * {
      margin: 0; 
      padding: 0; 
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f8f9fa;
      color: #333;
    }
    a {
      text-decoration: none;
      color: inherit;
    }

    /* Header */
    header {
      background: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 999;
    }
    .navbar {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 0;
    }
    .navbar .logo {
      font-weight: bold;
      font-size: 1.5rem;
      color:rgb(248, 190, 81);
    }
    .navbar ul {
      list-style: none;
      display: flex;
      gap: 1rem;
    }
    .navbar ul li a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .navbar ul li a:hover {
      color:rgb(233, 203, 103);
    }

    /* Hero Section */
    .hero {
      width: 100%;
      height: 250px;
      background: url('banner/b10.jpg') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .hero-overlay {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.4);
    }
    .hero-content {
      z-index: 1;
      color: #fff;
      text-align: center;
    }
    .hero-content h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }
    .hero-content p {
      font-size: 1.1rem;
    }

    /* Main Container */
    .container {
      width: 90%;
      max-width: 1200px;
      margin: 30px auto;
    }
    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
      gap: 20px;
    }
    .product-card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }
    .product-card:hover {
      transform: translateY(-5px);
    }
    .product-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      display: block;
    }
    .product-info {
      padding: 15px;
    }
    .product-info h3 {
      margin-bottom: 10px;
      font-size: 1.2rem;
      color:rgb(104, 94, 8);
    }
    .product-info p {
      font-size: 0.95rem;
      line-height: 1.5;
      color: #555;
    }
    .wishlist-btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 15px;
      background:rgb(116, 111, 45);
      color: #fff;
      border: none;
      border-radius: 20px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .wishlist-btn:hover {
      background:rgb(226, 169, 11);
    }

    /* Wishlist Icon */
    .wishlist-icon {
      position: fixed;
      top: 20px;
      right: 20px;
      background: #fff;
      border-radius: 50%;
      width: 50px; height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      cursor: pointer;
      z-index: 999;
    }
    .wishlist-icon img {
      width: 24px; height: 24px;
    }
    .wishlist-count {
      position: absolute;
      top: -5px; right: -5px;
      background: #dc3545;
      color: #fff;
      width: 18px; height: 18px;
      border-radius: 50%;
      font-size: 0.8rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Wishlist Sidebar */
    .wishlist-sidebar {
      position: fixed;
      top: 0; right: 0;
      width: 320px;
      height: 100%;
      background: #fff;
      box-shadow: -2px 0 5px rgba(0,0,0,0.2);
      transform: translateX(100%);
      transition: transform 0.3s ease;
      z-index: 1000;
      display: flex;
      flex-direction: column;
    }
    .wishlist-sidebar.open {
      transform: translateX(0);
    }
    .wishlist-header {
      background:rgb(110, 109, 2);
      color: #fff;
      padding: 15px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .wishlist-items {
      flex: 1;
      overflow-y: auto;
      padding: 15px;
    }
    .wishlist-item {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
      display: flex;
      gap: 10px;
    }
    .wishlist-item img {
      width: 60px; height: 60px;
      object-fit: cover;
      border-radius: 5px;
    }
    .item-details {
      flex: 1;
    }
    .item-details h4 {
      font-size: 1rem;
      margin-bottom: 5px;
      color:rgb(117, 114, 61);
    }
    .remove-btn {
      color: #dc3545;
      border: none;
      background: none;
      font-weight: 600;
      cursor: pointer;
    }
    .remove-btn:hover {
      text-decoration: underline;
    }

    .wishlist-footer {
      padding: 10px;
      border-top: 1px solid #eee;
      text-align: center;
    }

    /* Footer */
    footer {
      margin-top: 30px;
      padding: 15px 0;
      background: #fff;
      text-align: center;
      box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
      color: #777;
    }
    footer p {
      font-size: 0.9rem;
    }

    /* Responsive */
    @media(max-width: 768px) {
      .hero {
        height: 200px;
      }
      .hero-content h1 {
        font-size: 2rem;
      }
      .products-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

<!-- Header -->
<header>
  <div class="navbar">
    <div class="logo">WishMe</div>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="cart.php">Products</a></li>
      <li><a href="rekomendasi.php">Rekomendasi</a></li>
    </ul>
  </div>
</header>

<!-- Hero Section -->
<div class="hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Your Wishlist</h1>
    <p>Keep your favorite products in one place!</p>
  </div>
</div>

<!-- Main Container -->
<div class="container">
  <h2 style="margin-bottom: 15px; color:#007bff;">Our Products</h2>
  <div class="products-grid" id="product-list">
    <!-- Nanti diisi oleh JS (berdasarkan data dari PHP) -->
  </div>
</div>

<!-- Wishlist Icon -->
<div class="wishlist-icon" id="wishlist-icon">
  <img src="https://cdn-icons-png.flaticon.com/512/1077/1077035.png" alt="wishlist">
  <div class="wishlist-count" id="wishlist-count">0</div>
</div>

<!-- Wishlist Sidebar -->
<div class="wishlist-sidebar" id="wishlist-sidebar">
  <div class="wishlist-header">
    <h3>My Wishlist</h3>
    <button style="background:none; color:white; border:none; font-size:1.2rem; cursor:pointer;" id="close-wishlist">
      &times;
    </button>
  </div>
  <div class="wishlist-items" id="wishlist-items">
    <!-- Items go here -->
  </div>
  <div class="wishlist-footer">
    <p>Keep your dream items here!</p>
  </div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2023 WishMe. All rights reserved.</p>
</footer>

<script>
// Data Produk dari PHP
let products = <?php echo json_encode($products); ?>;

// Inisialisasi array wishlist (pakai localStorage)
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

// DOM elements
const productList = document.getElementById("product-list");
const wishlistSidebar = document.getElementById("wishlist-sidebar");
const wishlistIcon = document.getElementById("wishlist-icon");
const wishlistCount = document.getElementById("wishlist-count");
const wishlistItems = document.getElementById("wishlist-items");
const closeWishlistBtn = document.getElementById("close-wishlist");

/* Render daftar produk dari DB */
function renderProducts() {
  productList.innerHTML = "";
  products.forEach(prod => {
    // prod = {id, nama, harga, gambar, deskripsi}
    const card = document.createElement("div");
    card.classList.add("product-card");
    card.innerHTML = `
      <img src="${prod.gambar}" alt="${prod.nama}">
      <div class="product-info">
        <h3>${prod.nama}</h3>
        <p>${prod.deskripsi}</p>
        <p style="font-weight:600; margin:5px 0;">Rp ${prod.harga.toLocaleString()}</p>
        <button class="wishlist-btn" data-id="${prod.id}">Add to Wishlist</button>
      </div>
    `;
    productList.appendChild(card);
  });
}

/* Update tampilan wishlist count */
function updateWishlistCount() {
  wishlistCount.textContent = wishlist.length;
}

/* Render wishlist items */
function renderWishlist() {
  wishlistItems.innerHTML = "";
  wishlist.forEach(item => {
    const div = document.createElement("div");
    div.classList.add("wishlist-item");
    div.innerHTML = `
      <img src="${item.gambar}" alt="${item.nama}">
      <div class="item-details">
        <h4>${item.nama}</h4>
        <p style="color:#555;">Rp ${item.harga.toLocaleString()}</p>
      </div>
      <button class="remove-btn" data-id="${item.id}">Remove</button>
    `;
    wishlistItems.appendChild(div);
  });
}

/* Buka/tutup sidebar */
function openWishlist() {
  wishlistSidebar.classList.add("open");
}
function closeWishlist() {
  wishlistSidebar.classList.remove("open");
}

/* Tambah item ke wishlist */
function addToWishlist(prodId) {
  // cek apakah sudah ada
  const exist = wishlist.find(it => it.id == prodId);
  if (!exist) {
    // cari di data products
    const prod = products.find(p => p.id == prodId);
    if (prod) {
      wishlist.push(prod);
      localStorage.setItem("wishlist", JSON.stringify(wishlist));
      updateWishlistCount();
      renderWishlist();
    }
  }
}

/* Hapus item dari wishlist */
function removeFromWishlist(prodId) {
  wishlist = wishlist.filter(it => it.id != prodId);
  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateWishlistCount();
  renderWishlist();
}

/* Event listeners */
document.addEventListener("DOMContentLoaded", () => {
  // Render awal
  renderProducts();
  updateWishlistCount();
  renderWishlist();

  // Tambah wishlist
  productList.addEventListener("click", e => {
    if (e.target.classList.contains("wishlist-btn")) {
      const id = e.target.getAttribute("data-id");
      addToWishlist(id);
    }
  });

  // Remove wishlist
  wishlistItems.addEventListener("click", e => {
    if (e.target.classList.contains("remove-btn")) {
      const id = e.target.getAttribute("data-id");
      removeFromWishlist(id);
    }
  });

  // Buka/tutup sidebar
  wishlistIcon.addEventListener("click", openWishlist);
  closeWishlistBtn.addEventListener("click", closeWishlist);
});
</script>
</body>
</html>
