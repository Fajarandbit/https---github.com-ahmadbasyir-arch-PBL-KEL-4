<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// Query untuk mengambil semua riwayat
$query_riwayat = "SELECT p.*, m.namaLengkap as nama_peminjam, r.namaRuangan, u.namaUnit 
                  FROM peminjaman p
                  JOIN mahasiswa m ON p.idMahasiswa = m.id
                  LEFT JOIN ruangan r ON p.idRuangan = r.id
                  LEFT JOIN unit u ON p.idUnit = u.id
                  ORDER BY p.created_at DESC";
$result_riwayat = mysqli_query($conn, $query_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Global - Admin Panel</title>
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
                <li class="active"><a href="riwayat_global.php"><i class="fa-solid fa-history"></i> Riwayat Global</a></li>
                <li class="nav-title">Manajemen Data</li>
                <li><a href="manajemen_sarpras.php"><i class="fa-solid fa-boxes-stacked"></i> Data Sarpras</a></li>
                <li><a href="manajemen_user.php"><i class="fa-solid fa-users"></i> Data Pengguna</a></li>
                <li class="nav-title">Lainnya</li>
                <li><a href="laporan.php"><i class="fa-solid fa-file-alt"></i> Buat Laporan</a></li>
                <li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Kirim Pengumuman</a></li>
                <li><a href="log_aktivitas.php"><i class="fas fa-clipboard-list"></i> Log Aktivitas</a></li>
                <li><a href="proses/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header"><h1>Riwayat Peminjaman Global</h1></div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Item Dipinjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result_riwayat) > 0): ?>
                            <?php while($p = mysqli_fetch_assoc($result_riwayat)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($p['nama_peminjam']); ?></td>
                                    <td><?php echo htmlspecialchars($p['namaRuangan'] ?? $p['namaUnit']); ?></td>
                                    <td><?php echo date('d M Y, H:i', strtotime($p['created_at'])); ?></td>
                                    <td><span class="status-badge status-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">Belum ada riwayat peminjaman.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>