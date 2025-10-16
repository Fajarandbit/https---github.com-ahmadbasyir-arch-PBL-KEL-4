<?php
session_start();
include 'config.php'; // Pastikan ini terhubung ke database jika diperlukan untuk data dinamis

// Jika sudah login, arahkan ke dashboard yang sesuai
if (isset($_SESSION['id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard admin.php");
        exit();
    } elseif ($_SESSION['role'] == 'dosen') {
        header("Location: dashboard dosen.php"); // Perhatikan spasi di nama file
        exit();
    } elseif ($_SESSION['role'] == 'mahasiswa') {
        header("Location: dashboard users.php"); // Perhatikan spasi di nama file
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sarpras TI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-left">
            <img src="assets/images/Gedung Nadiem Makarim 1.jpg" alt="Gedung Nadiem Makarim" class="login-background-img">
            <div class="welcome-text">
                <h1>SELAMAT DATANG</h1>
                <p>Sistem Informasi Peminjaman Sarana dan Prasarana Berbasis Web untuk Prodi TI</p>
                <h2>POLITEKNIK NEGERI TANAH LAUT</h2>
            </div>
        </div>
        <div class="login-right">
            <div class="login-form-header">
                <div class="login-logos">
                    <img src="assets/images/Politeknik Negeri Tanah Laut.jpg" alt="Logo Politala" class="logo-politala">
                    <img src="assets/images/Teknologi Informasi.jpg" alt="Logo TI" class="logo-ti">
                </div>
                <h2>Masuk dan Verifikasi</h2>
                <p>Baru! Nikmati kemudahan sistem autentikasi tunggal untuk mengakses semua layanan dengan satu akun.</p>
            </div>
            <div class="login-social">
                <button class="btn-google"><i class="fab fa-google"></i> Google</button>
            </div>
            <div class="login-divider">
                <span>atau lanjutkan dengan</span>
            </div>
            <form action="proses/login.php" method="POST" class="login-form">
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-message">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                 <?php if (isset($_SESSION['success'])): ?>
                    <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="username">Email/akun pengguna*</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan email/NIM/Username yang terdaftar" required>
                </div>
                <div class="form-group">
                    <label for="password">Password*</label>
                    <div class="password-input-group">
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>
                <div class="form-options">
                    <a href="#" class="forgot-password">Lupa kata sandi?</a>
                </div>
                <button type="submit" name="login" class="btn-login">Masuk</button>
            </form>
            <div class="login-footer">
                <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function (e) {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
            this.classList.toggle('fa-eye');
        });
    </script>
</body>
</html>