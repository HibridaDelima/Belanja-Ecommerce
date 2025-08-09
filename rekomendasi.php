<?php
session_start();
include 'koneksi.php'; // Pastikan koneksi ke DB 'belanja' benar

/**
 * Fungsi untuk mendapatkan rekomendasi warna berdasarkan logika tertentu
 */
function getJasColors($bentuk, $kulit, $acara, $gaya) {
    if ($kulit === 'cerah') {
        return ["rose gold", "silver", "black"];
    } elseif ($kulit === 'sawo') {
        return ["coffe", "maroon", "taro"];
    } else {
        return ["sage", "dark grey"];
    }
}

function getRompiColors($bentuk, $kulit, $acara, $gaya) {
    $colors = [];
    if ($kulit === 'cerah') {
        $colors = ["navy terang geliter", "gold brown"];
    } elseif ($kulit === 'sawo') {
        $colors = ["maroon", "coffee"];
    } else {
        $colors = ["sage", "gold brown"];
    }
    if ($acara === 'formal') {
        $colors[] = "navy";
    } elseif ($acara === 'casual') {
        $colors[] = "maroon";
    } else {
        $colors[] = "coffee";
    }
    return array_unique($colors);
}

function getDasiColors($bentuk, $kulit, $acara, $gaya) {
    if ($acara === 'formal') {
        return ["black"];
    } elseif ($acara === 'casual') {
        return ["pink", "brown"];
    } else {
        return ["lilac", "sage"];
    }
}

/**
 * Fungsi untuk menentukan ukuran jas berdasarkan tinggi dan berat badan,
 * dengan kriteria sesuai data yang kamu berikan:
 * 
 *  Size M  : Tinggi 160-170 cm dan Berat 56-65 kg
 *  Size L  : Tinggi 165-175 cm dan Berat 66-80 kg
 *  Size XL : Tinggi 175-185 cm dan Berat 81-90 kg
 *  Size XXL: Tinggi 175-185 cm dan Berat 91-100 kg
 *
 * Pengecekan diurutkan agar jika input memenuhi kriteria L, maka yang diambil adalah "L".
 */
function getJasSize($tinggi, $berat) {
    if ($berat >= 66 && $berat <= 80 && $tinggi >= 165 && $tinggi <= 175) {
        return "L";
    } elseif ($berat >= 56 && $berat <= 65 && $tinggi >= 160 && $tinggi <= 170) {
        return "M";
    } elseif ($berat >= 81 && $berat <= 90 && $tinggi >= 175 && $tinggi <= 185) {
        return "XL";
    } elseif ($berat >= 91 && $berat <= 100 && $tinggi >= 175 && $tinggi <= 185) {
        return "XXL";
    } else {
        return "L"; // Default jika tidak masuk range
    }
}

/**
 * Untuk rompi, ukuran direkomendasikan 1 tingkat lebih kecil dari jas.
 * Jika ukuran jas M, maka rompi tetap M (tidak ada ukuran lebih kecil di tabel).
 */
function getRompiSize($jasSize) {
    $urutan = ["M", "L", "XL", "XXL"];
    $index = array_search($jasSize, $urutan);
    if ($index === false) {
        return "L";
    }
    if ($index > 0) {
        return $urutan[$index + 1];
    }
    return $urutan[0];
}

/**
 * Fungsi untuk mengembalikan detail pengukuran berdasarkan ukuran standar.
 */
function getSizeMeasurements($size) {
    $sizes = [
        "M" => [
            "Lebar dada"       => "49 cm",
            "Panjang"          => "72 cm",
            "Panjang Lengan"   => "59 cm",
            "Lebar Perut"      => "46 cm",
            "Bahu"             => "41 cm",
            "Lingkar Pinggang" => "86 cm"
        ],
        "L" => [
            "Lebar dada"       => "52 cm",
            "Panjang"          => "74 cm",
            "Panjang Lengan"   => "61 cm",
            "Lebar Perut"      => "49 cm",
            "Bahu"             => "45 cm",
            "Lingkar Pinggang" => "91.5 cm"
        ],
        "XL" => [
            "Lebar dada"       => "55 cm",
            "Panjang"          => "76 cm",
            "Panjang Lengan"   => "64 cm",
            "Lebar Perut"      => "54 cm",
            "Bahu"             => "48 cm",
            "Lingkar Pinggang" => "96.5 cm"
        ],
        "XXL" => [
            "Lebar dada"       => "60 cm",
            "Panjang"          => "80 cm",
            "Panjang Lengan"   => "64 cm",
            "Lebar Perut"      => "58 cm",
            "Bahu"             => "50 cm",
            "Lingkar Pinggang" => "107 cm"
        ],
    ];
    return $sizes[$size] ?? [];
}

// Inisialisasi hasil query dan rekomendasi size
$hasilJas   = null;
$hasilRompi = null;
$hasilDasi  = null;
$rekomSizeJas   = "";
$rekomSizeRompi = "";
$sizeMeasurements = [];
$showResult = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_survey'])) {
    $bentuk = $_POST['bentuk'] ?? '';
    $kulit  = $_POST['kulit']  ?? '';
    $acara  = $_POST['acara']  ?? '';
    $gaya   = $_POST['gaya']   ?? '';
    $tinggi = isset($_POST['tinggi']) ? (float) $_POST['tinggi'] : 0;
    $berat  = isset($_POST['berat'])  ? (float) $_POST['berat']  : 0;

    // Dapatkan array warna
    $jasColors   = getJasColors($bentuk, $kulit, $acara, $gaya);
    $rompiColors = getRompiColors($bentuk, $kulit, $acara, $gaya);
    $dasiColors  = getDasiColors($bentuk, $kulit, $acara, $gaya);

    // Tentukan rekomendasi ukuran untuk jas dan rompi
    if ($tinggi > 0 && $berat > 0) {
        $rekomSizeJas = getJasSize($tinggi, $berat);
        $rekomSizeRompi = getRompiSize($rekomSizeJas);
        $sizeMeasurements = getSizeMeasurements($rekomSizeJas);
    }

    // 1) Cari Jas di DB dengan tambahan filter ukuran
    if (!empty($jasColors)) {
        $colorConditions = [];
        foreach ($jasColors as $c) {
            $colorConditions[] = "deskripsi LIKE '%$c%'";
        }
        $colorClause = implode(" OR ", $colorConditions);
        $sqlJas = "SELECT * FROM produk2
                   WHERE kategori='jas'
                   AND ($colorClause)
                   AND deskripsi LIKE '%$rekomSizeJas%'
                   LIMIT 1";
        $resJas = $conn->query($sqlJas);
        if ($resJas && $resJas->num_rows > 0) {
            $hasilJas = $resJas->fetch_assoc();
        }
    }

    // 2) Cari Rompi di DB dengan filter ukuran khusus untuk rompi
    if (!empty($rompiColors)) {
        $colorConditions = [];
        foreach ($rompiColors as $c) {
            $colorConditions[] = "deskripsi LIKE '%$c%'";
        }
        $colorClause = implode(" OR ", $colorConditions);
        $sqlRompi = "SELECT * FROM produk2
                     WHERE kategori='rompi'
                     AND ($colorClause)
                     AND deskripsi LIKE '%$rekomSizeRompi%'
                     LIMIT 1";
        $resRompi = $conn->query($sqlRompi);
        if ($resRompi && $resRompi->num_rows > 0) {
            $hasilRompi = $resRompi->fetch_assoc();
        }
    }

    // 3) Cari Dasi di DB (ukuran tidak diterapkan untuk dasi)
    if (!empty($dasiColors)) {
        $colorConditions = [];
        foreach ($dasiColors as $c) {
            $colorConditions[] = "deskripsi LIKE '%$c%'";
        }
        $colorClause = implode(" OR ", $colorConditions);
        $sqlDasi = "SELECT * FROM produk2
                    WHERE kategori='dasi'
                    AND ($colorClause)
                    LIMIT 1";
        $resDasi = $conn->query($sqlDasi);
        if ($resDasi && $resDasi->num_rows > 0) {
            $hasilDasi = $resDasi->fetch_assoc();
        }
    }

    $showResult = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rekomendasi Berdasarkan Database</title>
  <style>
    /* CSS tetap sama seperti sebelumnya */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; color: #333; }
    a { text-decoration: none; color: inherit; }
    header { background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 999; }
    .navbar { width: 90%; max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; padding: 10px 0; }
    .navbar .logo { font-weight: bold; font-size: 1.5rem; color:rgb(151, 199, 252); }
    .navbar ul { list-style: none; display: flex; gap: 1rem; }
    .navbar ul li a { color: #333; font-weight: 500; transition: color 0.3s ease; }
    .navbar ul li a:hover { color:rgb(102, 203, 228); }
    .hero { width: 100%; height: 250px; background: url('banner/reko.jpg') center/cover no-repeat; display: flex; align-items: center; justify-content: center; position: relative; margin-bottom: 30px; }
    .hero-overlay { position: absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.4); }
    .hero-content { z-index: 1; color: #fff; text-align: center; }
    .hero-content h1 { font-size: 2.5rem; margin-bottom: 10px; }
    .hero-content p { font-size: 1.1rem; }
    .container { width: 90%; max-width: 800px; margin: 0 auto 50px; }
    .section-title { font-size: 1.8rem; color:rgb(78, 174, 187); margin-bottom: 20px; text-align: center; }
    form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 30px; }
    form h3 { margin-bottom: 10px; font-size: 1.2rem; color:rgb(22, 100, 131); }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
    .options { display: flex; gap: 15px; flex-wrap: wrap; }
    .options label { display: flex; align-items: center; gap: 5px; cursor: pointer; }
    .submit-btn { display: inline-block; background: #28a745; color: #fff; border: none; border-radius: 20px; padding: 10px 20px; font-weight: 600; cursor: pointer; transition: background 0.3s ease; }
    .submit-btn:hover { background: #218838; }
    #result { display: <?php echo $showResult ? 'block' : 'none'; ?>; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #ddd; }
    #result h4 { margin-bottom: 10px; color:rgb(96, 224, 233); }
    .product-reco { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 15px; }
    .product-reco img { width: 200px; height: 200px; object-fit: cover; border-radius: 8px; }
    .product-info { flex: 1; }
    .product-info h5 { margin-bottom: 5px; font-size: 1rem; color:rgb(40, 122, 133); }
    .product-info p { font-size: 0.9rem; color: #555; }
    .size-info { background: #eef; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    .size-info p { margin: 5px 0; font-size: 0.9rem; }
    footer { background: #fff; box-shadow: 0 -2px 5px rgba(0,0,0,0.1); padding: 15px 0; text-align: center; color: #777; }
    footer p { font-size: 0.9rem; }
  </style>
</head>
<body>
<!-- HEADER -->
<header>
  <div class="navbar">
    <div class="logo">MyShop</div>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="cart.php">Products</a></li>
      <li><a href="wishlist.php">Wishlist</a></li>
    </ul>
  </div>
</header>

<!-- HERO -->
<div class="hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Fashion Survey with Database</h1>
    <p>Find your perfect style & see actual products!</p>
  </div>
</div>

<!-- CONTAINER -->
<div class="container">
  <h2 class="section-title">Pilih Preferensi Anda</h2>
  <!-- SURVEY FORM -->
  <form method="POST">
    <div class="form-group">
      <h3>Bentuk Tubuh</h3>
      <div class="options">
        <label><input type="radio" name="bentuk" value="kurus" required> Kurus</label>
        <label><input type="radio" name="bentuk" value="atletis"> Atletis</label>
        <label><input type="radio" name="bentuk" value="berisi"> Berisi</label>
      </div>
    </div>

    <div class="form-group">
      <h3>Warna Kulit</h3>
      <div class="options">
        <label><input type="radio" name="kulit" value="cerah" required> Cerah</label>
        <label><input type="radio" name="kulit" value="sawo"> Sawo Matang</label>
        <label><input type="radio" name="kulit" value="gelap"> Gelap</label>
      </div>
    </div>

    <div class="form-group">
      <h3>Acara</h3>
      <div class="options">
        <label><input type="radio" name="acara" value="formal" required> Formal</label>
        <label><input type="radio" name="acara" value="casual"> Casual</label>
        <label><input type="radio" name="acara" value="smart"> Smart Casual</label>
      </div>
    </div>

    <div class="form-group">
      <h3>Gaya Pribadi</h3>
      <div class="options">
        <label><input type="radio" name="gaya" value="klasik" required> Elegan & Klasik</label>
        <label><input type="radio" name="gaya" value="minimalis"> Modern & Minimalis</label>
        <label><input type="radio" name="gaya" value="berani"> Trendi & Berani</label>
      </div>
    </div>

    <!-- Input tambahan untuk tinggi dan berat badan -->
    <div class="form-group">
      <h3>Tinggi Badan (cm)</h3>
      <input type="number" name="tinggi" step="0.1" required>
    </div>
    <div class="form-group">
      <h3>Berat Badan (kg)</h3>
      <input type="number" name="berat" step="0.1" required>
    </div>

    <button type="submit" name="submit_survey" class="submit-btn">Lihat Rekomendasi</button>
  </form>

  <!-- HASIL REKOMENDASI -->
  <div id="result">
    <h4>Hasil Rekomendasi:</h4>
    <?php if (!empty($rekomSizeJas)) : ?>
      <p><strong>Ukuran Jas:</strong> <?php echo $rekomSizeJas; ?></p>
      <p><strong>Ukuran Rompi:</strong> <?php echo $rekomSizeRompi; ?></p>
      <?php if (!empty($sizeMeasurements)) : ?>
        <div class="size-info">
          <h5>Detail Ukuran (<?php echo $rekomSizeJas; ?>):</h5>
          <?php foreach($sizeMeasurements as $label => $value): ?>
            <p><?php echo $label . ": " . $value; ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <!-- JAS -->
    <?php if ($hasilJas): ?>
      <div class="product-reco">
        <img src="<?php echo htmlspecialchars($hasilJas['gambar']); ?>" alt="Jas">
        <div class="product-info">
          <h5><?php echo htmlspecialchars($hasilJas['nama']); ?></h5>
          <p><?php echo htmlspecialchars($hasilJas['deskripsi']); ?></p>
        </div>
      </div>
    <?php else: ?>
      <p><em>Jas belum ditemukan yang cocok di DB.</em></p>
    <?php endif; ?>

    <!-- ROMPI -->
    <?php if ($hasilRompi): ?>
      <div class="product-reco">
        <img src="<?php echo htmlspecialchars($hasilRompi['gambar']); ?>" alt="Rompi">
        <div class="product-info">
          <h5><?php echo htmlspecialchars($hasilRompi['nama']); ?></h5>
          <p><?php echo htmlspecialchars($hasilRompi['deskripsi']); ?></p>
        </div>
      </div>
    <?php else: ?>
      <p><em>Rompi belum ditemukan yang cocok di DB.</em></p>
    <?php endif; ?>

    <!-- DASI -->
    <?php if ($hasilDasi): ?>
      <div class="product-reco">
        <img src="<?php echo htmlspecialchars($hasilDasi['gambar']); ?>" alt="Dasi">
        <div class="product-info">
          <h5><?php echo htmlspecialchars($hasilDasi['nama']); ?></h5>
          <p><?php echo htmlspecialchars($hasilDasi['deskripsi']); ?></p>
        </div>
      </div>
    <?php else: ?>
      <p><em>Dasi belum ditemukan yang cocok di DB.</em></p>
    <?php endif; ?>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <p>&copy; 2023 MyShop. All rights reserved.</p>
</footer>
</body>
</html>
