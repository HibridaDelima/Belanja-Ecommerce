<?php
session_start();
include 'koneksi.php'; // Pastikan koneksi ke database berhasil

$message = "";
$error = "";

/**
 * PROSES RESET PASSWORD
 * (Jika form reset password di-submit)
 */
if (isset($_POST['forgot_submit'])) {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "Password baru dan konfirmasi password tidak cocok!";
    } else {
        // Cek apakah email terdaftar di tabel users
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error = "Email tidak ditemukan!";
        } else {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmtUpdate = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmtUpdate->bind_param("ss", $hashed_password, $email);
            if ($stmtUpdate->execute()) {
                $message = "Password berhasil direset. Silakan Sign In dengan password baru.";
            } else {
                $error = "Terjadi kesalahan saat mengupdate password.";
            }
            $stmtUpdate->close();
        }
        $stmt->close();
    }
}

/**
 * PROSES SIGN UP
 * (Jika form sign up di-submit)
 */
if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Cek apakah email atau nama sudah ada di tabel users
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR name = ?");
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $error = "Email atau nama sudah digunakan, silakan gunakan yang lain!";
    } else {
        // Insert ke tabel users
        $stmtInsert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmtInsert->bind_param("sss", $name, $email, $password);
        if ($stmtInsert->execute()) {
            $message = "Registration successful!";
        } else {
            $error = "Error: " . $stmtInsert->error;
        }
        $stmtInsert->close();
    }
    $stmt->close();
}

/**
 * PROSES SIGN IN
 * (Jika form sign in di-submit)
 */
if (isset($_POST['signin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Cek terlebih dahulu di tabel admins
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Jika ditemukan di tabel admins
        $admin = $result->fetch_assoc();
        // Ganti password_verify dengan perbandingan string (sesuai kebutuhan Anda)
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid admin password!";
        }
    } else {
        // Jika tidak ditemukan di tabel admins, cek di tabel users
        $stmt->close();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                header("Location: index.php"); // Halaman user (misalnya homepage)
                exit();
            } else {
                $error = "Invalid user password!";
            }
        } else {
            $error = "No user found!";
        }
    }
}

/**
 * TAMPILAN HTML
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- File CSS -->
    <link rel="stylesheet" href="loginstyle.css">
</head>
<body>

<!-- Tampilkan pesan sukses atau error -->
<?php if (!empty($message)): ?>
    <div class="message"><?php echo $message; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="container" id="container">
    <!-- SIGN UP PANEL -->
    <div class="form-container sign-up">
        <form method="POST">
            <h1>Create Account</h1>
            <div class="social-icons">
                <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
            <span>or use your email for registration</span>
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="signup">Sign Up</button>
        </form>
    </div>

    <!-- SIGN IN PANEL -->
    <div class="form-container sign-in">
        <form method="POST">
            <h1>Sign In</h1>
            <div class="social-icons">
                <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
            <span>or use your email password</span>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <!-- Link Forgot Password -->
            <a href="#" id="forgotLink">Forget Your Password?</a>
            <button type="submit" name="signin">Sign In</button>
        </form>
    </div>

    <!-- FORGOT PASSWORD PANEL -->
    <div class="form-container forgot">
        <form method="POST">
            <h1>Reset Password</h1>
            <div class="social-icons">
                <!-- Contoh icon kunci -->
                <a href="#" class="icon"><i class="fa-solid fa-key"></i></a>
            </div>
            <span>Enter your email and new password</span>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="forgot_submit">Reset Password</button>
            <!-- Kembali ke Sign In -->
            <a href="#" id="backToLogin">Back to Sign In</a>
        </form>
    </div>

    <!-- TOGGLE PANEL (Sign In / Sign Up) -->
    <div class="toggle-container">
        <div class="toggle">
            <div class="toggle-panel toggle-left">
                <h1>Welcome Back!</h1>
                <p>Enter your personal details to use all of site features</p>
                <button class="hidden" id="login">Sign In</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Hello, Friend!</h1>
                <p>Register with your personal details to use all of site features</p>
                <button class="hidden" id="register">Sign Up</button>
            </div>
        </div>
    </div>
</div>

<!-- File JS -->
<script src="login.js"></script>
</body>
</html>
