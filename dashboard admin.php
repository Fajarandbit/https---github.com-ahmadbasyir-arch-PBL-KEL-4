<?php
include 'config.php';

// 1. OTENTIKASI & OTORISASI
// Memastikan hanya admin atau staff yang bisa mengakses halaman ini.
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// 2. LOGIKA PEMROSESAN AKSI
// Bagian ini menangani klik tombol "Setujui" atau "Tolak".
if (isset($_GET['action']) && isset($_GET['id'])) {
    $peminjamanId = (int)$_GET['id'];
    $action = $_GET['action'];
    $status = '';
    $pesan_notif = '';

    if ($action == 'approve') {
        $status = 'disetujui';
        $pesan_notif = 'Selamat! Pengajuan peminjaman Anda telah disetujui.';
    } elseif ($action == 'reject') {
        $status = 'ditolak';
        $pesan_notif = 'Mohon maaf, pengajuan peminjaman Anda ditolak.';
    }

    if (!empty($status)) {
        $conn->begin_transaction();
        try {
            // Update status peminjaman
            $stmt_update = $conn->prepare("UPDATE peminjaman SET status = ? WHERE id = ? AND status = 'pending'");
            $stmt_update->bind_param("si", $status, $peminjamanId);
            $stmt_update->execute();

            // Kirim notifikasi ke user
            $stmt_notif = $conn->prepare("INSERT INTO notifikasi (idPeminjaman, pesan, status) VALUES (?, ?, 'terkirim')");
            $stmt_notif->bind_param("is", $peminjamanId, $pesan_notif);
            $stmt_notif->execute();
            
            $conn->commit();
            $_SESSION['success'] = "Aksi berhasil diproses.";
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $_SESSION['error'] = "Gagal memproses aksi.";
        }
        // Redirect untuk refresh halaman dan membersihkan URL
        header("Location: dashboard_admin.php");
        exit();
    }
}

// 3. PENGAMBILAN DATA
// Mengambil semua data yang akan ditampilkan di dashboard.
$user_nama = $_SESSION['namaLengkap'];
$user_role = $_SESSION['role'];
$user_type = ($user_role == 'admin') ? "Administrator" : "Staff";
$user_icon = ($user_role == 'admin') ? "fas fa-user-shield" : "fas fa-user-cog";

// Query untuk kartu statistik
$stats_result = mysqli_query($conn, "SELECT (SELECT COUNT(*) FROM peminjaman WHERE status = 'pending') as total_pending, (SELECT COUNT(*) FROM peminjaman WHERE status = 'disetujui') as total_disetujui, (SELECT COUNT(*) FROM ruangan) as total_ruangan, (SELECT COUNT(*) FROM unit) as total_unit");
$stats = mysqli_fetch_assoc($stats_result);

// Query untuk daftar pengajuan yang perlu di proses
$peminjaman_pending = mysqli_query($conn, "SELECT p.*, m.namaLengkap, m.nim, r.namaRuangan, u.namaUnit FROM peminjaman p JOIN mahasiswa m ON p.idMahasiswa = m.id LEFT JOIN ruangan r ON p.idRuangan = r.id LEFT JOIN unit u ON p.idUnit = u.id WHERE p.status = 'pending' ORDER BY p.created_at ASC");

// Query untuk memantau status semua sarpras
$now = date("Y-m-d H:i:s");
$monitor_sarpras = mysqli_query($conn, "SELECT id, namaRuangan, 'Ruangan' as tipe, (SELECT COUNT(*) FROM peminjaman WHERE idRuangan = ruangan.id AND status = 'disetujui' AND '$now' BETWEEN CONCAT(tanggalPinjam, ' ', jamMulai) AND CONCAT(tanggalPinjam, ' ', jamSelesai)) as is_dipinjam FROM ruangan UNION SELECT id, namaUnit as namaRuangan, 'Unit' as tipe, (SELECT COUNT(*) FROM peminjaman WHERE idUnit = unit.id AND status = 'disetujui') as is_dipinjam FROM unit ORDER BY tipe, namaRuangan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Sarpras TI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header"><h2><i class="fas fa-cogs"></i> Admin Panel</h2></div>
            <div class="sidebar-user">
                <div class="user-avatar"><i class="<?php echo $user_icon; ?>"></i></div>
                <div class="user-info"><h3><?php echo htmlspecialchars($user_nama); ?></h3><p><?php echo $user_type; ?></p></div>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="dashboard_admin.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
                
                <li class="nav-title">Manajemen Peminjaman</li>
                <li><a href="approval.php"><i class="fa-solid fa-bell"></i> Permintaan Peminjaman</a></li>
                <li><a href="riwayat_global.php"><i class="fa-solid fa-history"></i> Riwayat Global</a></li>
                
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
            <div class="header header-admin">
                <h1>Dashboard Kontrol Sarpras</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($user_nama); ?>. Kelola dan monitor semua aktivitas dari sini.</p>
            </div>
            
            <div class="dashboard-cards">
                <div class="card"><div class="card-icon bg-warning"><i class="fas fa-inbox"></i></div><div class="card-content"><h3>Pengajuan Baru</h3><p class="card-value"><?php echo $stats['total_pending']; ?></p></div></div>
                <div class="card"><div class="card-icon bg-success"><i class="fas fa-tasks"></i></div><div class="card-content"><h3>Peminjaman Aktif</h3><p class="card-value"><?php echo $stats['total_disetujui']; ?></p></div></div>
                <div class="card"><div class="card-icon bg-primary"><i class="fas fa-building"></i></div><div class="card-content"><h3>Total Ruangan</h3><p class="card-value"><?php echo $stats['total_ruangan']; ?></p></div></div>
                <div class="card"><div class="card-icon bg-info"><i class="fas fa-toolbox"></i></div><div class="card-content"><h3>Total Unit</h3><p class="card-value"><?php echo $stats['total_unit']; ?></p></div></div>
            </div>

            <div class="dashboard-grid">
                <div class="main-column">
                    <div class="interactive-table">
                        <div class="section-header"><h2><i class="fas fa-bell"></i> Pusat Aksi (Pengajuan Peminjaman)</h2></div>
                        <?php if (mysqli_num_rows($peminjaman_pending) > 0): ?>
                            <div class="table-container">
                                <table class="data-table">
                                    <thead><tr><th>Peminjam</th><th>Item</th><th>Waktu</th><th style="width: 150px;">Aksi</th></tr></thead>
                                    <tbody>
                                        <?php while ($p = mysqli_fetch_assoc($peminjaman_pending)): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($p['namaLengkap']); ?><br><small><?php echo htmlspecialchars($p['nim']); ?></small></td>
                                                <td><?php echo htmlspecialchars($p['namaRuangan'] ?? $p['namaUnit']); ?></td>
                                                <td><?php echo date('d M', strtotime($p['tanggalPinjam'])) . ' ' . date('H:i', strtotime($p['jamMulai'])); ?></td>
                                                <td>
                                                    <a href="?action=approve&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Setujui</a>
                                                    <a href="?action=reject&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Tolak</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state"><i class="fas fa-check-double"></i><p>Tidak ada pengajuan baru untuk diproses.</p></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="side-column">
                    <div class="monitor-panel">
                        <div class="section-header"><h2><i class="fas fa-desktop"></i> Monitor Status Sarpras</h2></div>
                        <div class="monitor-list">
                            <?php while ($item = mysqli_fetch_assoc($monitor_sarpras)): ?>
                                <div class="monitor-item">
                                    <span class="monitor-icon"><?php echo $item['tipe'] == 'Ruangan' ? '<i class="fas fa-door-open"></i>' : '<i class="fas fa-projector"></i>'; ?></span>
                                    <span class="monitor-name"><?php echo htmlspecialchars($item['namaRuangan']); ?></span>
                                    <?php if ($item['is_dipinjam'] > 0): ?>
                                        <span class="status-badge status-dipinjam">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="status-badge status-tersedia">Tersedia</span>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>