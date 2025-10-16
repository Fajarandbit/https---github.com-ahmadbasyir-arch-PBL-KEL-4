<?php
include 'config.php';

// Jika sudah login, arahkan ke dashboard yang sesuai
if (isset($_SESSION['id'])) {
    if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'staff') {
        header("Location: dashboard admin.php");
    } elseif ($_SESSION['role'] == 'dosen') {
        header("Location: dashboard dosen.php");
    } else {
        header("Location: dashboard users.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sarpras TI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-left">
            <img src="assets/images/Gedung Nadiem Makarim 1.jpg" alt="Gedung Kuliah" class="login-background-img">
            <div class="welcome-text">
                <h1>BUAT AKUN BARU</h1>
                <p>Sistem Informasi Peminjaman Sarana & Prasarana</p>
                <h2>TEKNOLOGI INFORMASI</h2>
            </div>
        </div>
        <div class="login-right">
            <div class="login-form-header">
                <div class="login-logos">
    <img src="assets/images/Politeknik Negeri Tanah Laut.jpg" alt="Logo Politala" class="logo-politala">
    <img src="assets/images/Teknologi Informasi.jpg" alt="Logo TI" class="logo-ti">
</div>
                <h2>Formulir Pendaftaran</h2>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <form action="proses/register.php" method="POST" class="login-form">
                <div class="form-group"><label for="namaLengkap">Nama Lengkap</label><input type="text" id="namaLengkap" name="namaLengkap" required></div>
                <div class="form-group"><label for="username">Username</label><input type="text" id="username" name="username" required></div>
                <div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" required></div>
                <div class="form-group"><label for="nim">NIM / NIP</label><input type="text" id="nim" name="nim" required></div>
                <div class="form-group">
                    <label for="role">Peran</label>
                    <select id="role" name="role" required>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-group">
                        <input type="password" id="password" name="password" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>
                <button type="submit" name="register" class="btn-login">Daftar</button>
            </form>
            <div class="login-footer">
                <p>Sudah punya akun? <a href="index.php">Masuk di sini</a></p>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>