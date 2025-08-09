// Ambil elemen container utama
const container = document.getElementById('container');

// Tombol "Sign Up" dan "Sign In" (pada toggle panel)
const registerBtn = document.getElementById('register');
const loginBtn = document.getElementById('login');

// Link "Forget Your Password?" di panel Sign In
const forgotLink = document.getElementById('forgotLink');
// Link "Back to Sign In" di panel Forgot Password
const backToLogin = document.getElementById('backToLogin');

// Event untuk tombol "Sign Up"
if (registerBtn) {
    registerBtn.addEventListener('click', () => {
        // Tambahkan class "active" untuk memicu animasi slider ke form Sign Up
        container.classList.add("active");
        // Pastikan mode forgot password dinonaktifkan
        container.classList.remove("forgot-active");
    });
}

// Event untuk tombol "Sign In"
if (loginBtn) {
    loginBtn.addEventListener('click', () => {
        // Hapus class "active" untuk kembali ke form Sign In
        container.classList.remove("active");
        // Pastikan mode forgot password dinonaktifkan
        container.classList.remove("forgot-active");
    });
}

// Event untuk link "Forget Your Password?"
if (forgotLink) {
    forgotLink.addEventListener('click', (e) => {
        e.preventDefault();
        // Aktifkan mode forgot password
        container.classList.add("forgot-active");
        // Nonaktifkan mode Sign Up (jika sedang aktif)
        container.classList.remove("active");
    });
}

// Event untuk link "Back to Sign In" di panel Forgot Password
if (backToLogin) {
    backToLogin.addEventListener('click', (e) => {
        e.preventDefault();
        // Kembali ke mode Sign In
        container.classList.remove("forgot-active");
        // Tetap hapus mode Sign Up
        container.classList.remove("active");
    });
}
