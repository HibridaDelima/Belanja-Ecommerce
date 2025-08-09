<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data user dari DB
$user_id = $_SESSION['user_id'];
$sql     = "SELECT * FROM users WHERE id = '$user_id'";
$result  = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    // Jika data user tidak ditemukan, bisa diarahkan ke login
    header("Location: login.php");
    exit;
}

// Ambil nama, email, dll. dari $user
$username  = $user['name'];
$userEmail = $user['email'];
$userprofile_picture = !empty($user['profile_picture']) 
    ? $user['profile_picture']  
    : 'uploads/default.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section id="header">
        <a href="#"><img src="product/logo2.png" alt=""></a>
        <!-- Klik nama user untuk buka pop-up profile -->
        <a href="#" id="openProfileMenu" class="profile-link">
            <?php echo htmlspecialchars($username); ?>
        </a>
    </section>
   
    <!-- Pop-up Profil -->
    <div class="profile-menu" id="profileMenu">
        <!-- Tombol close -->
        <button class="close-btn" id="closeProfileMenu">×</button>

        <!-- Foto Profil -->
        <img src="<?php echo htmlspecialchars($userprofile_picture); ?>" alt="Profile Picture" class="profile-pic">

        <!-- Nama & Email -->
        <h2><?php echo htmlspecialchars($username); ?></h2>
        <p><?php echo htmlspecialchars($userEmail); ?></p>
        <p style="color:#999; font-size:14px;">User ID: <?php echo $user['id']; ?></p>

        <!-- Tindakan -->
        <a href="profile.php" class="profile-action">My account</a>
        <a href="index.php" class="profile-action">Home</a>
        <!-- Tombol Sign Out -> Munculkan pop-up konfirmasi -->
        <button id="logoutBtn" class="profile-action logout-btn">Sign Out</button>
    </div>

    <!-- Pop-up Konfirmasi Logout -->
    <div class="logout-confirm" id="logoutConfirm">
        <div class="confirm-box">
            <p>Apakah Anda ingin logout?</p>
            <button id="confirmYes" class="yes-btn">Iya</button>
            <button id="confirmNo" class="no-btn">Tidak</button>
        </div>
    </div>

    <!-- JavaScript Langsung di Sini agar "tidak terpisah" -->
    <script>
    // Ambil elemen-elemen
    const openProfileBtn = document.getElementById("openProfileMenu");
    const closeProfileBtn = document.getElementById("closeProfileMenu");
    const profileMenu     = document.getElementById("profileMenu");

    const logoutBtn       = document.getElementById("logoutBtn");
    const logoutConfirm   = document.getElementById("logoutConfirm");
    const confirmYes      = document.getElementById("confirmYes");
    const confirmNo       = document.getElementById("confirmNo");

    // Buka pop-up profile
    if (openProfileBtn) {
        openProfileBtn.addEventListener("click", function(e) {
            e.preventDefault(); 
            profileMenu.style.display = "flex"; // tampilkan pop-up
        });
    }

    // Tutup pop-up profile
    if (closeProfileBtn) {
        closeProfileBtn.addEventListener("click", function() {
            profileMenu.style.display = "none";
        });
    }

    // Klik "Sign Out" -> muncul konfirmasi logout
    logoutBtn.addEventListener("click", function(e) {
        e.preventDefault();
        // Tutup menu profile, buka pop-up konfirmasi
        profileMenu.style.display = "none";
        logoutConfirm.style.display = "flex";
    });

    // Jika user klik "Iya" -> panggil logout.php
    confirmYes.addEventListener("click", function() {
        window.location.href = "logout.php";
    });

    // Jika user klik "Tidak" -> kembali ke menu profile
    confirmNo.addEventListener("click", function() {
        logoutConfirm.style.display = "none";
        profileMenu.style.display = "flex";
    });
    </script>

    <div>
        <ul id="navbar">
            <li><a class="active" href="index.php">Home</a></li>
            <li><a href="cart.php">Shop</a></li>
            <li><a href="blog.html">Blog</a></li>
            <li><a href="about.html">About</a></li>
        </ul>
    </div>

    <section id="hero">
        <h4>ZIVPASSEN</h4>
        <h2>Elegance</h2>
        <h1>In Every Stitch</h1>
        <p>Smart shopping bigger savings.</p>
        <button>Shop Now</button>
    </section>
    <a href="https://wa.me/62570060042" target="_blank" class="whatsapp-button">
        <img src="baju/WALOG.png" alt="WhatsApp">
    </a>
    <section id="feature" class="section-p1">
        <div class="fe-box">
            <img src="features/f1.png" alt="">
            <h6>Cash On Delivery</h6>
        </div>
        <div class="fe-box">
            <img src="features/f2.png" alt="">
            <h6>Online Order</h6>
        </div>
        <div class="fe-box">
            <img src="features/f3.png" alt="">
            <h6>Save Money</h6>
        </div>
        <div class="fe-box">
            <img src="features/f4.png" alt="">
            <h6>Promotions</h6>
        </div>
        <div class="fe-box">
            <img src="features/f5.png" alt="">
            <h6>Best Deal</h6>
        </div>
        <div class="fe-box">
            <img src="features/f6.png" alt="">
            <h6>Trusted Seller</h6>
        </div>
    </section>

    <section id="product1" class="section-p1">
        <h2>Best Product</h2>
        <p>Produk terbaik Zivpassen yang akan kamu sukai</p>
        <div class="pro-container">
            <div class="pro">
                <img src="baju/1.jpeg" alt="">
                <div class="des">
                    <span>Jas dan Celana Pria</span>
                    <h5>Rose Gold</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 352.000.00</h4>
                </div>
                <a href="addcart.php?id=1&name=Rose Gold&price=352000"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
            <div class="pro">
                <img src="baju/2.jpeg" alt="">
                <div class="des">
                    <span>Jas dan Celana Pria</span>
                    <h5>Coffe</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 470.800.00</h4>
                </div>
                <a href="addcart.php?id=2&name=Coffe&price=470800"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
            <div class="pro">
                <img src="baju/3.jpeg" alt="">
                <div class="des">
                    <span>Jas dan Celana Pria</span>
                    <h5>Dark Grey</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 470.800.00</h4>
                </div>
                <a href="addcart.php?id=3&name=Dark Grey&price=470800"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
            <div class="pro">
                <img src="baju/4.jpeg" alt="">
                <div class="des">
                    <span>Jas dan Celana Pria</span>
                    <h5>Silver</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 470.800.00</h4>
                </div>
                <a href="addcart.php?id=4&name=Silver&price=470800"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
        </div>
    </section>

    <section id="banner" class="section-m1">
        <h4>ZIVPASSEN</h4>
        <h2>4.9★<span> FROM</span> 1,8k Reviews</h2>
        <a href="TESTI.php"><button class="normal">Explore More</button></a>
    </section>

    <section id="product1" class="section-p1">
        <h2>Aksesoris</h2>
        <p>Menyediakan juga aksesoris tambahan untuk lebih stylish</p>
        <div class="pro-container">
            <div class="pro">
                <img src="baju/dasi5.webp" alt="">
                <div class="des">
                    <span>Dasi Polos</span>
                    <h5>Pink</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 35.000.00</h4>
                </div>
                <a href="addcart.php?id=19&name=Pink&price=35000"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
            <div class="pro">
                <img src="baju/rompi.webp" alt="">
                <div class="des">
                    <span>Rompi Vest</span>
                    <h5>Nevy Terang Geliter</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 178.640.00</h4>
                </div>
                <a href="addcart.php?id=13&name=Nevy Terang Geliter&price=178640"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
            <div class="pro">
                <img src="baju/rompi2.webp" alt="">
                <div class="des">
                    <span>Rompi Vest</span>
                    <h5>Gold Brown</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 176.000.00</h4>
                </div>
                <a href="addcart.php?id=14&name=Gold Brown&price=176000"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
            <div class="pro">
                <img src="baju/dasi7.webp" alt="">
                <div class="des">
                    <span>Dasi Pita</span>
                    <h5>Lilac</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>IDR 28.000.00</h4>
                </div>
                <a href="addcart.php?id=20&name=Lilac&price=28000"><i class="fa-solid fa-cart-shopping shopping"></i></a>
            </div>
        </div>
    </section>

    <section id="sm-banner" class="section-p1">
        <div class="banner-box" style="background-image: url('asset/yugu.jpeg');">
            <h4>Tailored Just for You</h4>
            <h2>Perfect Fit,</h2>
            <span>Made with precision by Ziv Passen.</span>
            <button class="white" onclick="window.location.href='blog.html#blog1'">
                More Info
            </button>
        </div>
        <div class="banner-box banner-box2" style="background-image: url('banner/fas1.jpeg');">
            <h4>For You Only</h4>
            <h2>Premium Fashion</h2>
            <span>High-quality products with stunning designs.</span>
            <button class="white" onclick="window.location.href='blog.html#blog2'">
                Collection
            </button>
        </div>
    </section>

    <section id="banner3">
        <div class="banner-box" style="background-image: url('asset/1.jpeg'); background-size: cover; background-position: center;">
            <h2>Jas PREMIUM</h2>
            <h3>Jas premium bahan berkualitas.</h3>
        </div>
        <div class="banner-box banner-box2" style="background-image: url('baju/rompi5.webp'); background-size: cover; background-position: center;">
            <h2>Rompi PREMIUM</h2>
            <h3>Rompi premium desain elegan.</h3>
        </div>
        <div class="banner-box banner-box3" style="background-image: url('baju/dasi3.webp'); background-size: cover; background-position: center;">
            <h2>Dasi PREMIUM</h2>
            <h3>Dasi premium tampilan elegan.</h3>
        </div>
    </section>

    <section id="newsletter" class="section-p1 section-m1">
        <div class="newstext">
            <h4>Be the first to know!</h4>
            <p>Get exclusive updates on our latest collections and <span> special offers.</span></p>
        </div>
        <div class="form">
            <input type="text" placeholder="Your email address">
            <button class="normal">Sign Up</button>
        </div>
    </section>

    <!-- Footer start -->
    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="product/logo2.png" alt="">
            <h4>Contact</h4>
            <p><strong>No Telepon:</strong>+62-57-00-60-042</p>
            <p><strong>Email:</strong> Zivpassen@gmail.com</p>
            <div class="follow">
                <h4>Follow Us</h4>
                <div class="icon">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-whatsapp"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-shopee"></i>
                    <i class="fab fa-tiktok"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <h4>About</h4>
            <a href="about.html">About us</a>
            <a href="blog.html">Delivery Information</a>
            <a href="#">Contact Us</a>
        </div>

        <div class="col">
            <h4>My Account</h4>
            <a href="login.php">Sign In</a>
            <a href="cart.php">View Cart</a>
            <a href="wishlist.php">My Wishlist</a>
            <a href="rekomendasi.php">Rekomendasi</a>
        </div>

        <div class="col install">
            <h4>Install</h4>
            <p>From App Store or Google Play</p>
            <div class="row">
                <img src="pay/app.jpg" alt="">
                <img src="pay/play.jpg" alt="">
            </div>
            <p>Secured Payment Gateaway</p>
            <img src="pay/pay.png" alt="">
        </div>
    </footer>
    <!-- Footer end -->

    <script src="script.js"></script>
</body>
</html>
