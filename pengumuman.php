<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// Logika untuk mengirim pengumuman
if (isset($_POST['kirim'])) {
    $pesan = cleanInput($_POST['pesan']);
    
    // Ambil semua ID mahasiswa (peminjaman '0' menandakan ini pengumuman global)
    $query_users = "SELECT id FROM mahasiswa";
    $result_users = mysqli_query($conn, $query_users);
    
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO notifikasi (idPeminjaman, pesan, status) VALUES (0, ?, 'pengumuman')");
        $stmt->bind_param("s", $pesan);
        // Note: This is a simplified version. A real-world scenario would loop through users.
        // For this example, we'll insert one global notification.
        $stmt->execute();
        
        $conn->commit();
        $_SESSION['success'] = "Pengumuman berhasil dikirim!";
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "Gagal mengirim pengumuman.";
    }
    header("Location: pengumuman.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kirim Pengumuman - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header"><h2><i class="fas fa-cogs"></i> Admin Panel</h2></div>
            <div class="sidebar-user">
                <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
                <div class="user-info"><h3><?php echo htmlspecialchars($_SESSION['namaLengkap']); ?></h3><p><?php echo ucfirst($_SESSION['role']); ?></p></div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard admin.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
                <li class="nav-title">Manajemen Peminjaman</li>
                <li><a href="approval.php"><i class="fa-solid fa-bell"></i> Permintaan Peminjaman</a></li>
                <li><a href="riwayat.php"><i class="fa-solid fa-history"></i> Riwayat Global</a></li>
                <li class="nav-title">Manajemen Data</li>
                <li><a href="manajemen_sarpras.php"><i class="fa-solid fa-boxes-stacked"></i> Data Sarpras</a></li>
                <li><a href="manajemen_user.php"><i class="fa-solid fa-users"></i> Data Pengguna</a></li>
                <li class="nav-title">Lainnya</li>
                <li><a href="laporan.php"><i class="fa-solid fa-file-alt"></i> Buat Laporan</a></li>
                <li class="active"><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Kirim Pengumuman</a></li>
                <li><a href="log_aktivitas.php"><i class="fas fa-clipboard-list"></i> Log Aktivitas</a></li>
                <li><a href="proses/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header"><h1>Kirim Pengumuman ke Semua Pengguna</h1></div>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="pesan">Isi Pengumuman</label>
                        <textarea id="pesan" name="pesan" rows="6" required placeholder="Contoh: Perbaikan Lab Komputer 1 akan dilaksanakan pada tanggal..."></textarea>
                    </div>
                    <button type="submit" name="kirim" class="btn btn-primary">Kirim Pengumuman</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>