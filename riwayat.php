<?php
include 'config.php';

// 1. OTENTIKASI & OTORISASI
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

// 2. PENGAMBILAN DATA PENGGUNA
$userId = $_SESSION['id'];
$userRole = $_SESSION['role'];
$userNama = $_SESSION['namaLengkap'];

// Ambil inisial nama untuk avatar di header
$inisialNama = '';
$words = explode(' ', $userNama);
foreach ($words as $word) {
    $inisialNama .= strtoupper(substr($word, 0, 1));
    if (strlen($inisialNama) >= 2) break;
}

// Ambil notifikasi untuk header
$stmtNotif = $conn->prepare("SELECT * FROM notifikasi n JOIN peminjaman p ON n.idPeminjaman = p.id WHERE p.idMahasiswa = ? ORDER BY n.created_at DESC LIMIT 5");
$stmtNotif->bind_param("i", $userId);
$stmtNotif->execute();
$notifikasiList = $stmtNotif->get_result()->fetch_all(MYSQLI_ASSOC);
$notifikasiCount = count($notifikasiList);

// 3. PENGAMBILAN DATA RIWAYAT BERDASARKAN PERAN
$resultRiwayat = null;
if ($userRole == 'admin' || $userRole == 'staff') {
    // Admin melihat semua riwayat
    $resultRiwayat = mysqli_query($conn, "SELECT p.*, m.namaLengkap as namaPeminjam, r.namaRuangan, u.namaUnit FROM peminjaman p JOIN mahasiswa m ON p.idMahasiswa = m.id LEFT JOIN ruangan r ON p.idRuangan = r.id LEFT JOIN unit u ON p.idUnit = u.id ORDER BY p.created_at DESC");
} else {
    // User melihat riwayat pribadi
    $stmt = $conn->prepare("SELECT p.*, r.namaRuangan, u.namaUnit FROM peminjaman p LEFT JOIN ruangan r ON p.idRuangan = r.id LEFT JOIN unit u ON p.idUnit = u.id WHERE p.idMahasiswa = ? ORDER BY p.created_at DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $resultRiwayat = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman - Sarpras TI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <?php if ($userRole == 'admin' || $userRole == 'staff'): ?>
                <div class="sidebar-header"><h2><i class="fas fa-cogs"></i> Admin Panel</h2></div>
                <div class="sidebar-user">
                    <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
                    <div class="user-info"><h3><?php echo htmlspecialchars($userNama); ?></h3><p><?php echo ucfirst($userRole); ?></p></div>
                </div>
                <ul class="sidebar-menu">
                    <li><a href="dashboard admin.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
                    <li class="nav-title">Manajemen Peminjaman</li>
                    <li><a href="approval.php"><i class="fa-solid fa-bell"></i> Permintaan</a></li>
                    <li class="active"><a href="riwayat_global.php"><i class="fa-solid fa-history"></i> Riwayat Global</a></li>
                    <li class="nav-title">Manajemen Data</li>
                    <li><a href="manajemen_sarpras.php"><i class="fa-solid fa-boxes-stacked"></i> Data Sarpras</a></li>
                    <li><a href="manajemen_user.php"><i class="fa-solid fa-users"></i> Data Pengguna</a></li>
                    <li class="nav-title">Lainnya</li>
                    <li><a href="laporan.php"><i class="fa-solid fa-file-alt"></i> Laporan</a></li>
                    <li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a></li>
                    <li><a href="proses/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                </ul>
            <?php else: // Dosen & Mahasiswa ?>
                <div class="sidebar-header"><h2>Sarpras TI</h2></div>
                <div class="sidebar-user">
                    <div class="user-avatar"><i class="fas <?php echo ($userRole == 'dosen') ? 'fa-user-tie' : 'fa-user-graduate'; ?>"></i></div>
                    <div class="user-info"><h3><?php echo htmlspecialchars($userNama); ?></h3><p><?php echo ucfirst($userRole); ?></p></div>
                </div>
                <ul class="sidebar-menu">
                    <li><a href="<?php echo ($userRole == 'dosen') ? 'dashboard dosen.php' : 'dashboard users.php'; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="has-submenu">
                        <a href="#"><i class="fas fa-plus-circle"></i> Ajukan Peminjaman</a>
                        <ul class="submenu">
                            <li><a href="peminjaman.php?jenis=ruangan"><i class="fas fa-door-open"></i> Ruangan</a></li>
                            <li><a href="peminjaman.php?jenis=unit"><i class="fas fa-toolbox"></i> Unit</a></li>
                        </ul>
                    </li>
                    <li class="active"><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
                </ul>
            <?php endif; ?>
        </div>
        
        <div class="main-content">
            <div class="header header-dark">
                <div class="header-left">
                    <div class="logos">
                        <img src="assets/images/Politeknik Negeri Tanah Laut.jpg" alt="Logo Politala">
                        <img src="assets/images/Teknologi Informasi.jpg" alt="Logo TI">
                    </div>
                    <div class="title-container">
                        <h2>Sarana & Prasarana</h2>
                        <p>Teknologi Informasi</p>
                    </div>
                </div>
                <div class="header-right">
                    <div class="notification-bell icon-link" id="notificationBell">
                        <i class="fas fa-bell"></i>
                        <?php if ($notifikasiCount > 0): ?>
                            <span class="notification-count"><?php echo $notifikasiCount; ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="profile-avatar" id="profileAvatar"><?php echo htmlspecialchars($inisialNama); ?></div>
                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-dropdown-header"><span>Notifikasi Terbaru</span></div>
                        <div class="notification-dropdown-body">
                            <?php if ($notifikasiCount > 0): ?>
                                <?php foreach ($notifikasiList as $notif): ?>
                                    <a href="notifikasi.php" class="notification-dropdown-item"><div class="content"><p><?php echo htmlspecialchars($notif['pesan']); ?></p><div class="time"><?php echo date('d M Y, H:i', strtotime($notif['created_at'])); ?></div></div></a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a href="#" class="notification-dropdown-item"><div class="content"><p>Tidak ada notifikasi baru.</p></div></a>
                            <?php endif; ?>
                        </div>
                        <div class="notification-dropdown-footer"><a href="notifikasi.php">Lihat Semua Notifikasi</a></div>
                    </div>
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="profil.php"><i class="fas fa-user"></i> Lihat Profil</a>
                        <a href="riwayat.php"><i class="fas fa-history"></i> Aktivitas Saya</a>
                        <div class="divider"></div>
                        <a href="proses/logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                    </div>
                </div>
            </div>

            <div class="dashboard-content-area">
                <div class="section-header"><h1><?php echo ($userRole == 'admin' || $userRole == 'staff') ? 'Riwayat Peminjaman Global' : 'Riwayat Peminjaman Saya'; ?></h1></div>
                <div class="interactive-table">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <?php if ($userRole == 'admin' || $userRole == 'staff'): ?><th>Peminjam</th><?php endif; ?>
                                <th>Item</th>
                                <th>Tanggal Diajukan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultRiwayat && $resultRiwayat->num_rows > 0): ?>
                                <?php while($p = $resultRiwayat->fetch_assoc()): ?>
                                    <tr>
                                        <?php if ($userRole == 'admin' || $userRole == 'staff'): ?><td><?php echo htmlspecialchars($p['namaPeminjam']); ?></td><?php endif; ?>
                                        <td><?php echo htmlspecialchars($p['namaRuangan'] ?? $p['namaUnit']); ?></td>
                                        <td><?php echo date('d M Y, H:i', strtotime($p['created_at'])); ?></td>
                                        <td><span class="status-badge status-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                                        <td><a href="detail_peminjaman.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-info">Detail</a></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center">Belum ada riwayat peminjaman.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Skrip untuk dropdown header
        const notifBell = document.getElementById('notificationBell');
        const notifDropdown = document.getElementById('notificationDropdown');
        const profileAvatar = document.getElementById('profileAvatar');
        const profileDropdown = document.getElementById('profileDropdown');

        if (notifBell) {
            notifBell.addEventListener('click', function(e) {
                e.stopPropagation();
                notifDropdown.classList.toggle('show');
                if (profileDropdown) profileDropdown.classList.remove('show');
            });
        }
        if (profileAvatar) {
            profileAvatar.addEventListener('click', function(e) {
                e.stopPropagation();
                if (profileDropdown) profileDropdown.classList.toggle('show');
                if (notifDropdown) notifDropdown.classList.remove('show');
            });
        }
        window.addEventListener('click', function(e) {
            if (notifDropdown && notifDropdown.classList.contains('show')) notifDropdown.classList.remove('show');
            if (profileDropdown && profileDropdown.classList.contains('show')) profileDropdown.classList.remove('show');
        });
    });
    </script>
</body>
</html>