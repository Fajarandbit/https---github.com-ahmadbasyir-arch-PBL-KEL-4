<?php
include 'config.php';
// Otentikasi & Otorisasi...

if (isset($_POST['tambah'])) {
    // Salin logika dari proses_register.php, tetapi sederhanakan
    // Pastikan admin bisa mengatur password awal dan peran pengguna
    $username = cleanInput($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hash password
    $namaLengkap = cleanInput($_POST['namaLengkap']);
    $email = cleanInput($_POST['email']);
    $nim = cleanInput($_POST['nim']);
    $role = cleanInput($_POST['role']);
    $prodi = cleanInput($_POST['prodi']);
    
    // Logika INSERT ke tabel `mahasiswa` dan `dosen`/`staff` jika perlu
    // ...
    
    $_SESSION['success'] = "Pengguna baru berhasil ditambahkan!";
    header("Location: manajemen_user.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            </div>
        
        <div class="main-content">
            <div class="header"><h1>Tambah Data Pengguna Baru</h1></div>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="namaLengkap">Nama Lengkap</label>
                        <input type="text" name="namaLengkap" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password Awal</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="role">Peran (Role)</label>
                        <select name="role" required>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan Pengguna</button>
                        <a href="manajemen_user.php" class="btn btn-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>