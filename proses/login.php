<?php
include '../config.php';

if (isset($_POST['login'])) {
    $userInput = $_POST['username']; // Ini bisa berisi username, email, atau nim
    $password = $_POST['password'];

    // [PERBAIKAN UTAMA] Query sekarang mencari di tiga kolom: username, email, ATAU nim
    $stmt = $conn->prepare("SELECT id, password, role, namaLengkap FROM mahasiswa WHERE username = ? OR email = ? OR nim = ?");
    $stmt->bind_param("sss", $userInput, $userInput, $userInput);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password dengan metode yang aman
        if (password_verify($password, $user['password'])) {
            // Jika password benar, atur session
            $_SESSION['id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['namaLengkap'] = $user['namaLengkap'];

            // Arahkan ke dashboard yang sesuai
            if ($user['role'] == 'admin' || $user['role'] == 'staff') {
                header("Location: ../dashboard admin.php");
            } elseif ($user['role'] == 'dosen') {
                header("Location: ../dashboard dosen.php");
            } else { // Mahasiswa
                header("Location: ../dashboard users.php");
            }
            exit();

        } else {
            // Jika password salah
            $_SESSION['error'] = "Password yang Anda masukkan salah.";
            header("Location: ../index.php");
            exit();
        }
    } else {
        // Jika user tidak ditemukan di ketiga kolom tersebut
        $_SESSION['error'] = "Akun tidak ditemukan. Periksa kembali Username/Email/NIM Anda.";
        header("Location: ../index.php");
        exit();
    }
} else {
    // Jika halaman diakses secara langsung
    header("Location: ../index.php");
    exit();
}
?>