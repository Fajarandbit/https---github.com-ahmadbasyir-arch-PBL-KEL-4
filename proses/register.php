<?php
include '../config.php';

if (isset($_POST['register'])) {
    $namaLengkap = $_POST['namaLengkap'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $nim = $_POST['nim'];
    $password = $_POST['password'];
    $role = $_POST['role']; // [PERUBAHAN UTAMA] Mengambil data peran dari form

    // Validasi dasar
    if (empty($namaLengkap) || empty($username) || empty($email) || empty($nim) || empty($password) || empty($role)) {
        $_SESSION['error'] = "Semua field wajib diisi.";
        header("Location: ../register.php");
        exit();
    }

    // Cek apakah username atau email sudah ada
    $stmt = $conn->prepare("SELECT id FROM mahasiswa WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $_SESSION['error'] = "Username atau Email sudah terdaftar.";
        header("Location: ../register.php");
        exit();
    }

    // Hash password sebelum disimpan
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Simpan ke database menggunakan prepared statement
    $stmt = $conn->prepare("INSERT INTO mahasiswa (namaLengkap, username, email, nim, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $namaLengkap, $username, $email, $nim, $hashedPassword, $role);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Pendaftaran berhasil! Silakan login dengan akun baru Anda.";
        header("Location: ../index.php");
        exit();
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat pendaftaran.";
        header("Location: ../register.php");
        exit();
    }
} else {
    header("Location: ../register.php");
    exit();
}
?>