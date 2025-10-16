<?php
include 'config.php';

// Cek apakah user sudah login dan role-nya dosen
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'dosen') {
    header("Location: index.php");
    exit();
}

// Ambil data user dari session dan database
$user_id = $_SESSION['id'];
$query_user = "SELECT m.namaLengkap, d.nipDosen FROM mahasiswa m JOIN dosen d ON m.id = d.idMahasiswa WHERE m.id = ?";
$stmt_user = $conn->prepare($query_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user_result = $stmt_user->get_result();
$user = $user_result->fetch_assoc();

if (!$user) {
    // Jika data dosen tidak ditemukan, logout untuk keamanan
    session_destroy();
    header("Location: index.php");
    exit();
}
$user_nama = $user['namaLengkap'];
$user_nip = $user['nipDosen'];

// Statistik personal dosen
$query_stats = "SELECT
    (SELECT COUNT(*) FROM peminjaman WHERE idMahasiswa = ? AND status IN ('pending', 'disetujui')) as total_aktif,
    (SELECT COUNT(*) FROM peminjaman WHERE idMahasiswa = ? AND status = 'pending') as total_pending,
    (SELECT COUNT(*) FROM notifikasi n JOIN peminjaman p ON n.idPeminjaman = p.id WHERE p.idMahasiswa = ?) as total_notif";
$stmt_stats = $conn->prepare($query_stats);
$stmt_stats->bind_param("iii", $user_id, $user_id, $user_id);
$stmt_stats->execute();
$stats = $stmt_stats->get_result()->fetch_assoc();

// Ambil data peminjaman aktif milik dosen ini
$query_peminjaman = "SELECT p.*, r.namaRuangan, u.namaUnit
                    FROM peminjaman p
                    LEFT JOIN ruangan r ON p.idRuangan = r.id
                    LEFT JOIN unit u ON p.idUnit = u.id
                    WHERE p.idMahasiswa = ? AND p.status IN ('pending', 'disetujui')
                    ORDER BY p.created_at DESC";
$stmt_peminjaman = $conn->prepare($query_peminjaman);
$stmt_peminjaman->bind_param("i", $user_id);
$stmt_peminjaman->execute();
$peminjaman_aktif = $stmt_peminjaman->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - Sarpras TI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar sidebar-dosen">
            <div class="sidebar-header"><h2>Sarpras TI</h2></div>
            <div class="sidebar-user">
                <div class="user-avatar"><i class="fas fa-user-tie"></i></div>
                <div class="user-info">
                    <h3><?php echo $user_nama; ?></h3>
                    <p class="user-role">Dosen</p>
                    <p class="user-nip">NIP: <?php echo $user_nip; ?></p>
                </div>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="dashboard dosen.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="peminjaman.php"><i class="fas fa-plus-circle"></i> Ajukan Peminjaman</a></li>
                <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat Peminjaman</a></li>
                <li><a href="notifikasi.php"><i class="fas fa-bell"></i> Notifikasi</a></li>
                <li><a href="proses/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header header-dosen"><h1>Dashboard Dosen</h1></div>

            <div class="quick-access">
                <h2>Akses Cepat</h2>
                <div class="quick-access-buttons">
                    <a href="peminjaman.php?item=ruang_kelas" class="btn btn-outline-dosen"><i class="fas fa-chalkboard-teacher"></i> Pinjam Ruang Kelas</a>
                    <a href="peminjaman.php?item=proyektor" class="btn btn-outline-dosen"><i class="fas fa-video"></i> Pinjam Proyektor</a>
                    <a href="peminjaman.php?item=lab" class="btn btn-outline-dosen"><i class="fas fa-flask"></i> Pinjam Laboratorium</a>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="card card-dosen"><div class="card-icon bg-primary-dosen"><i class="fas fa-calendar-check"></i></div><div class="card-content"><h3>Peminjaman Aktif</h3><p class="card-value"><?php echo $stats['total_aktif']; ?></p></div></div>
                <div class="card card-dosen"><div class="card-icon bg-warning-dosen"><i class="fas fa-clock"></i></div><div class="card-content"><h3>Menunggu</h3><p class="card-value"><?php echo $stats['total_pending']; ?></p></div></div>
                <div class="card card-dosen"><div class="card-icon bg-info-dosen"><i class="fas fa-bell"></i></div><div class="card-content"><h3>Notifikasi</h3><p class="card-value"><?php echo $stats['total_notif']; ?></p></div></div>
            </div>

            <div class="recent-peminjaman">
                <h2>Peminjaman Aktif Anda</h2>
                <?php if ($peminjaman_aktif->num_rows > 0): ?>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr><th>ID</th><th>Tanggal</th><th>Item</th><th>Status</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                <?php while ($p = $peminjaman_aktif->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $p['id']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($p['tanggalPinjam'])); ?></td>
                                        <td><?php echo $p['namaRuangan'] ?? $p['namaUnit']; ?></td>
                                        <td><span class="status-badge status-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                                        <td>
                                            <?php if ($p['status'] == 'disetujui'): ?>
                                                <a href="pengembalian.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-success">Kembalikan</a>
                                            <?php else: ?>
                                                <a href="detail_peminjaman.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-info">Detail</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p>Anda tidak memiliki peminjaman aktif.</p>
                        <a href="peminjaman.php" class="btn btn-primary">Ajukan Peminjaman Baru</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>