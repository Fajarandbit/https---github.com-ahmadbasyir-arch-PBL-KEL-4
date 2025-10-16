<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

$laporan_data = [];
// Logika untuk filter laporan berdasarkan tanggal
if (isset($_POST['generate'])) {
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    
    $stmt = $conn->prepare("SELECT p.*, m.namaLengkap as nama_peminjam, r.namaRuangan, u.namaUnit 
                            FROM peminjaman p
                            JOIN mahasiswa m ON p.idMahasiswa = m.id
                            LEFT JOIN ruangan r ON p.idRuangan = r.id
                            LEFT JOIN unit u ON p.idUnit = u.id
                            WHERE p.tanggalPinjam BETWEEN ? AND ?
                            ORDER BY p.tanggalPinjam ASC");
    $stmt->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
    $stmt->execute();
    $laporan_data = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Laporan - Admin Panel</title>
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
                <li class="active"><a href="laporan.php"><i class="fa-solid fa-file-alt"></i> Buat Laporan</a></li>
                <li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Kirim Pengumuman</a></li>
                <li><a href="log_aktivitas.php"><i class="fas fa-clipboard-list"></i> Log Aktivitas</a></li>
                <li><a href="proses/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header"><h1>Laporan Peminjaman</h1></div>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_mulai">Dari Tanggal</label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_selesai">Sampai Tanggal</label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" required>
                        </div>
                    </div>
                    <button type="submit" name="generate" class="btn btn-primary">Tampilkan Laporan</button>
                </form>
            </div>

            <?php if (isset($_POST['generate'])): ?>
            <div class="interactive-table mt-4">
                <div class="section-header"><h2>Hasil Laporan</h2><button onclick="window.print()" class="btn btn-sm btn-info"><i class="fas fa-print"></i> Cetak</button></div>
                <table class="data-table">
                    <thead><tr><th>Tanggal</th><th>Peminjam</th><th>Item</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php while($row = $laporan_data->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($row['tanggalPinjam'])); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_peminjam']); ?></td>
                            <td><?php echo htmlspecialchars($row['namaRuangan'] ?? $row['namaUnit']); ?></td>
                            <td><span class="status-badge status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>