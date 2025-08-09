<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data user dari database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Jika form disubmit (method POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name           = $_POST['name'];
    $email          = $_POST['email'];
    $address        = $_POST['address'];
    $phone_number   = $_POST['phone_number'];
    $profile_picture = $_FILES['profile_picture']['name'];

    // Proses upload file jika ada file baru
    if (!empty($profile_picture)) {
        $target_dir  = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file);
    } else {
        // Jika tidak upload foto baru, gunakan foto lama
        $target_file = $user['profile_picture'];
    }

    // Update data user
    $stmt = $conn->prepare("UPDATE users 
                            SET name = ?, email = ?, address = ?, phone_number = ?, profile_picture = ? 
                            WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $email, $address, $phone_number, $target_file, $user_id);

    if ($stmt->execute()) {
        $success_message = "Profile updated successfully!";
    } else {
        $error_message   = "Error: " . $stmt->error;
    }
    $stmt->close();

    // Refresh data user setelah update
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Font Poppins (untuk teks umum) -->
    <link 
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" 
      rel="stylesheet"
    >
    <!-- Font Cinzel Decorative (untuk tulisan 'zivpassen' yang mewah) -->
    <link 
      href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" 
      rel="stylesheet"
    >
    <!-- Font Awesome -->
    <link 
      rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    >
    <!-- Custom CSS -->
    <style>
        /* RESET CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #dac47d; /* Warna latar */
            color: #333;
        }

        /*******************************************
         * NAVIGATION (Gaya Mewah)
         *******************************************/
        nav {
          display: flex;
          align-items: center;
          justify-content: space-between;
          background: linear-gradient(90deg, #1a1a1a 0%, #000 100%);
          padding: 15px 50px;
          box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .nav-left {
          font-family: 'Cinzel Decorative', cursive;
          font-size: 1.8rem;
          font-weight: 700;
          text-transform: uppercase;
          color: #dac47d;
          letter-spacing: 2px;
        }
        .nav-right a {
          margin-left: 30px;
          text-decoration: none;
          color: #dac47d;
          font-weight: 500;
          transition: color 0.3s ease;
        }
        .nav-right a:hover {
          color: #fff;
        }

        /*******************************************
         * CONTAINER PROFILE
         *******************************************/
        .profile-container {
            position: relative; /* agar dekorasi bisa absolute */
            max-width: 1000px;
            margin: 50px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            overflow: hidden;
            display: flex;
            flex-direction: row;
            align-items: stretch;
        }

        /* Dekorasi bulat di pojok container */
        .profile-container::before {
            content: "";
            position: absolute;
            top: -60px;
            right: -60px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(218,196,125,0.5) 0%, rgba(218,196,125,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }

        /* Bagian kiri: foto & ringkasan */
        .profile-sidebar {
            background: #fdfdfd;
            padding: 30px;
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #eee;
            position: relative;
            z-index: 1; /* di atas dekorasi */
        }

        .profile-sidebar img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 3px solid #dac47d;
        }

        /* Ikon 'spa' di samping nama (aksesoris unik) */
        .profile-sidebar h2 {
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 10px;
            position: relative;
            padding-left: 30px; /* space utk ikon di kiri */
        }
        .profile-sidebar h2::before {
            content: "\f5bb"; /* spa icon (FontAwesome) */
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 2px;
            font-size: 1.2rem;
            color: #dac47d;
        }

        .profile-sidebar p {
            margin-bottom: 5px;
            font-size: 0.95rem;
            color: #555;
        }

        /* Bagian kanan: form */
        .profile-content {
            width: 60%;
            padding: 30px;
            position: relative;
            z-index: 1; /* di atas dekorasi */
        }

        .profile-content h1 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.8rem;
            color: #333;
        }

        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .profile-form .form-group {
            margin-bottom: 15px;
        }

        .profile-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .profile-form input[type="text"],
        .profile-form input[type="email"],
        .profile-form input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.95rem;
        }

        .profile-form input[type="file"] {
            padding: 5px;
        }

        .profile-form .btn {
            background-color: #5cb85c;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-align: center;
            width: 100%;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        .profile-form .btn:hover {
            background-color: #4cae4c;
        }

        @media screen and (max-width: 768px) {
            .profile-container {
                flex-direction: column;
            }
            .profile-sidebar, .profile-content {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eee;
            }
            .profile-content {
                border-bottom: none;
            }
            .profile-container::before {
                display: none; /* sembunyikan dekorasi bulat di layar kecil agar tidak mengganggu */
            }
        }
    </style>
</head>
<body>

<!-- NAVIGATION (Mewah seperti di blog) -->
<nav>
  <div class="nav-left">zivpassen</div>
  <div class="nav-right">
    <a href="index.php">Home</a>
    <a href="cart.php">Shop</a>
  </div>
</nav>

<!-- CONTAINER PROFILE -->
<div class="profile-container">
    <!-- Bagian Kiri: Foto Profil & Ringkasan -->
    <div class="profile-sidebar">
        <?php if (!empty($user['profile_picture'])): ?>
            <img 
              src="<?php echo htmlspecialchars($user['profile_picture']); ?>" 
              alt="Profile Picture"
            >
        <?php else: ?>
            <img 
              src="https://via.placeholder.com/120?text=No+Image" 
              alt="No Profile Picture"
            >
        <?php endif; ?>
        <h2><?php echo htmlspecialchars($user['name']); ?></h2>
        <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($user['address']); ?></p>
        <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($user['phone_number']); ?></p>
    </div>

    <!-- Bagian Kanan: Form -->
    <div class="profile-content">
        <h1>User Profile</h1>

        <?php if (isset($success_message)) echo "<p class='success'>$success_message</p>"; ?>
        <?php if (isset($error_message)) echo "<p class='error'>$error_message</p>"; ?>

        <form method="POST" enctype="multipart/form-data" class="profile-form">
            <div class="form-group">
                <label for="name">Name:</label>
                <input 
                  type="text" 
                  id="name" 
                  name="name" 
                  value="<?php echo htmlspecialchars($user['name']); ?>" 
                  required
                >
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input 
                  type="email" 
                  id="email" 
                  name="email" 
                  value="<?php echo htmlspecialchars($user['email']); ?>" 
                  required
                >
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input 
                  type="text" 
                  id="address" 
                  name="address" 
                  value="<?php echo htmlspecialchars($user['address']); ?>" 
                  required
                >
            </div>
            <div class="form-group">
                <label for="phone_number">Phone Number:</label>
                <input 
                  type="text" 
                  id="phone_number" 
                  name="phone_number" 
                  value="<?php echo htmlspecialchars($user['phone_number']); ?>" 
                  required
                >
            </div>
            <div class="form-group">
                <label for="profile_picture">Profile Picture:</label>
                <input 
                  type="file" 
                  id="profile_picture" 
                  name="profile_picture"
                >
            </div>
            <button type="submit" class="btn">Update Profile</button>
        </form>
    </div>
</div>

</body>
</html>
