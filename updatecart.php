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

if (isset($_POST['id_produk']) && isset($_POST['aksi'])) {
    $id_produk = $_POST['id_produk'];
    $aksi = $_POST['aksi'];

    // Cek apakah ini item custom (diawali 'CUSTOM-') atau item biasa
    if (strpos($id_produk, 'CUSTOM-') === 0) {
        // -----------------------------
        // 1) UPDATE ITEM CUSTOM
        // -----------------------------
        // Ambil ID custom (angka setelah 'CUSTOM-')
        $custom_id = substr($id_produk, 7);

        // Cek apakah item custom sudah ada di tabel custom_cart
        $query = "SELECT * FROM custom_cart 
                  WHERE user_id = '$user_id' 
                    AND id = '$custom_id'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $qty = $row['jumlah'];
            $harga = $row['harga'];

            if ($aksi === "tambah") {
                // Tambah jumlah
                $new_qty = $qty + 1;
                $new_total = $new_qty * $harga;
                $update = "UPDATE custom_cart
                           SET jumlah = '$new_qty', total_harga = '$new_total'
                           WHERE user_id = '$user_id'
                             AND id = '$custom_id'";
                mysqli_query($conn, $update);
            } elseif ($aksi === "kurang") {
                if ($qty > 1) {
                    $new_qty = $qty - 1;
                    $new_total = $new_qty * $harga;
                    $update = "UPDATE custom_cart
                               SET jumlah = '$new_qty', total_harga = '$new_total'
                               WHERE user_id = '$user_id'
                                 AND id = '$custom_id'";
                    mysqli_query($conn, $update);
                } else {
                    // Jika qty == 1, hapus item
                    $delete = "DELETE FROM custom_cart
                               WHERE user_id = '$user_id'
                                 AND id = '$custom_id'";
                    mysqli_query($conn, $delete);
                }
            }
        } else {
            // Jika belum ada di custom_cart dan aksi tambah => (opsional) insert
            if ($aksi === "tambah") {
                // Tergantung logika: user tidak menambahkan custom lewat update_cart
                // Biasanya penambahan item custom lewat file custom_cart.php
                // Kita kosongkan atau biarkan
            }
        }
    } else {
        // -----------------------------
        // 2) UPDATE ITEM BIASA
        // -----------------------------
        $query = "SELECT * FROM cart 
                  WHERE user_id = '$user_id'
                    AND produk_id = '$id_produk'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $qty = $row['jumlah'];

            if ($aksi === "tambah") {
                // Update jumlah +1
                $new_qty = $qty + 1;
                $update = "UPDATE cart
                           SET jumlah = '$new_qty'
                           WHERE user_id = '$user_id'
                             AND produk_id = '$id_produk'";
                mysqli_query($conn, $update);
            } elseif ($aksi === "kurang") {
                if ($qty > 1) {
                    $new_qty = $qty - 1;
                    $update = "UPDATE cart
                               SET jumlah = '$new_qty'
                               WHERE user_id = '$user_id'
                                 AND produk_id = '$id_produk'";
                    mysqli_query($conn, $update);
                } else {
                    // Hapus item jika qty == 1
                    $delete = "DELETE FROM cart
                               WHERE user_id = '$user_id'
                                 AND produk_id = '$id_produk'";
                    mysqli_query($conn, $delete);
                }
            }
        } else {
            // Jika belum ada di cart dan aksi tambah => insert baru
            if ($aksi === "tambah") {
                $insert = "INSERT INTO cart (user_id, produk_id, jumlah)
                           VALUES ('$user_id', '$id_produk', 1)";
                mysqli_query($conn, $insert);
            }
        }
    }

    // -----------------------------
    // HITUNG ULANG TOTAL & BANGUN HTML
    // -----------------------------
    $totalBelanja = 0;
    $jumlah_total = 0;
    $cart_html = "";

    // 1) Produk Biasa
    $queryCart = "SELECT cart.*, produk.nama, produk.harga, produk.gambar
                  FROM cart
                  INNER JOIN produk ON cart.produk_id = produk.id
                  WHERE cart.user_id = '$user_id'";
    $resultCart = mysqli_query($conn, $queryCart);

    if ($resultCart && mysqli_num_rows($resultCart) > 0) {
        while ($item = mysqli_fetch_assoc($resultCart)) {
            $qty = $item['jumlah'];
            $harga = $item['harga'];
            $subtotal = $harga * $qty;
            $totalBelanja += $subtotal;
            $jumlah_total += $qty;

            $cart_html .= '
                <div class="cart-item" data-id="'.$item['produk_id'].'">
                    <a href="detail_produk.php?id='.$item['produk_id'].'">
                        <img src="'.htmlspecialchars($item['gambar']).'" 
                             alt="'.htmlspecialchars($item['nama']).'" 
                             width="60" height="60" 
                             onerror="this.style.display=\'none\'">
                    </a>
                    <div class="cart-details">
                        <p class="product-name">'.htmlspecialchars($item['nama']).'</p>
                        <p class="product-price">Rp '.number_format($harga, 0, ",", ".").'</p>
                        <div class="quantity">
                            <button class="btn-update" data-id="'.$item['produk_id'].'" data-action="kurang">-</button>
                            <span class="jumlah">'.$qty.'</span>
                            <button class="btn-update" data-id="'.$item['produk_id'].'" data-action="tambah">+</button>
                        </div>
                    </div>
                    <a href="hapus_keranjang.php?id='.$item['produk_id'].'" class="remove-btn" data-id="'.$item['produk_id'].'">Hapus</a>
                </div>';
        }
    }

    // 2) Produk Custom
    $queryCustom2 = "SELECT * FROM custom_cart
                     WHERE user_id = '$user_id'";
    $resultCustom2 = mysqli_query($conn, $queryCustom2);

    if ($resultCustom2 && mysqli_num_rows($resultCustom2) > 0) {
        while ($c = mysqli_fetch_assoc($resultCustom2)) {
            $custom_id = $c['id']; // primary key di custom_cart
            $qty = $c['jumlah'];
            $harga = $c['harga'];
            $subtotal = $c['total_harga']; // atau $qty * $harga
            $totalBelanja += $subtotal;
            $jumlah_total += $qty;

            // Buat ID unik 'CUSTOM-xx'
            $produk_id_custom = 'CUSTOM-'.$custom_id;

            // Buat HTML
            $cart_html .= '
                <div class="cart-item" data-id="'.$produk_id_custom.'">
                    <a href="#">
                        <img src="images/'.htmlspecialchars($c['gambar']).'" 
                             alt="Custom '.htmlspecialchars($c['jenis']).'"
                             width="60" height="60"
                             onerror="this.style.display=\'none\'">
                    </a>
                    <div class="cart-details">
                        <p class="product-name">Custom '.htmlspecialchars($c['jenis']).'</p>
                        <p class="product-price">Rp '.number_format($harga, 0, ",", ".").'</p>
                        <div class="quantity">
                            <button class="btn-update" data-id="'.$produk_id_custom.'" data-action="kurang">-</button>
                            <span class="jumlah">'.$qty.'</span>
                            <button class="btn-update" data-id="'.$produk_id_custom.'" data-action="tambah">+</button>
                        </div>
                    </div>
                    <a href="hapus_keranjang.php?id='.$produk_id_custom.'" class="remove-btn" data-id="'.$produk_id_custom.'">Hapus</a>
                </div>';
        }
    }

    // Jika keranjang benar-benar kosong
    if (empty($cart_html)) {
        $cart_html = '<p>Keranjang kosong</p>';
    }

    echo json_encode([
        "status" => "success",
        "cart_html" => $cart_html,
        "total" => $totalBelanja,
        "jumlah_total" => $jumlah_total
    ]);
    exit();
}

// Jika tidak memenuhi syarat
echo json_encode(["status" => "error"]);
exit();
