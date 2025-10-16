<?php
include 'config.php';

// 1. OTENTIKASI & OTORISASI
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: index.php");
    exit();
}

// 2. PENGAMBILAN DATA
$userId = $_SESSION['id'];
$userNama = $_SESSION['namaLengkap'];
$inisialNama = '';
$words = explode(' ', $userNama);
foreach ($words as $word) {
    $inisialNama .= strtoupper(substr($word, 0, 1));
    if (strlen($inisialNama) >= 2) break;
}

// Query untuk statistik
$stmtStats = $conn->prepare("SELECT (SELECT COUNT(*) FROM peminjaman WHERE idMahasiswa = ? AND status IN ('pending', 'disetujui')) as totalAktif, (SELECT COUNT(*) FROM peminjaman WHERE idMahasiswa = ? AND status = 'pending') as totalPending, (SELECT COUNT(*) FROM peminjaman WHERE idMahasiswa = ? AND status = 'disetujui') as totalDisetujui, (SELECT COUNT(*) FROM peminjaman WHERE idMahasiswa = ?) as totalRiwayat");
$stmtStats->bind_param("iiii", $userId, $userId, $userId, $userId);
$stmtStats->execute();
$stats = $stmtStats->get_result()->fetch_assoc();

// Query untuk tabel peminjaman terkini
$stmtTerkini = $conn->prepare("SELECT p.id, p.tanggalPinjam, p.status, r.namaRuangan, u.namaUnit FROM peminjaman p LEFT JOIN ruangan r ON p.idRuangan = r.id LEFT JOIN unit u ON p.idUnit = u.id WHERE p.idMahasiswa = ? ORDER BY p.created_at DESC LIMIT 5");
$stmtTerkini->bind_param("i", $userId);
$stmtTerkini->execute();
$peminjamanTerkini = $stmtTerkini->get_result();

// Query untuk notifikasi
$stmtNotif = $conn->prepare("SELECT * FROM notifikasi n JOIN peminjaman p ON n.idPeminjaman = p.id WHERE p.idMahasiswa = ? ORDER BY n.created_at DESC LIMIT 5");
$stmtNotif->bind_param("i", $userId);
$stmtNotif->execute();
$notifikasiList = $stmtNotif->get_result()->fetch_all(MYSQLI_ASSOC);
$notifikasiCount = count($notifikasiList);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa - Sarpras TI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar sidebar-mahasiswa">
            <div class="sidebar-header"><h2>Sarpras TI</h2></div>
            <div class="sidebar-user">
                <div class="user-avatar"><i class="fas fa-user-graduate"></i></div>
                <div class="user-info"><h3><?php echo htmlspecialchars($userNama); ?></h3><p>Mahasiswa</p></div>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="dashboard users.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="has-submenu">
                    <a href="#"><i class="fas fa-plus-circle"></i> Ajukan Peminjaman</a>
                    <ul class="submenu">
                        <li><a href="peminjaman.php?jenis=ruangan"><i class="fas fa-door-open"></i> Peminjaman Ruangan</a></li>
                        <li><a href="peminjaman.php?jenis=unit"><i class="fas fa-toolbox"></i> Peminjaman Unit</a></li>
                    </ul>
                </li>
                <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
            </ul>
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
                    <div class="profile-avatar" id="profileAvatar">
                        <?php echo htmlspecialchars($inisialNama); ?>
                    </div>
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
                <div class="section-header"><h1>Dashboard</h1></div>
                <div class="dashboard-cards">
                    <div class="card"><div class="card-icon bg-primary"><i class="fas fa-calendar-check"></i></div><div class="card-content"><h3>Peminjaman Aktif</h3><p class="card-value"><?php echo $stats['totalAktif']; ?></p></div></div>
                    <div class="card"><div class="card-icon bg-warning"><i class="fas fa-clock"></i></div><div class="card-content"><h3>Menunggu Persetujuan</h3><p class="card-value"><?php echo $stats['totalPending']; ?></p></div></div>
                    <div class="card"><div class="card-icon bg-success"><i class="fas fa-check-circle"></i></div><div class="card-content"><h3>Telah Disetujui</h3><p class="card-value"><?php echo $stats['totalDisetujui']; ?></p></div></div>
                    <div class="card"><div class="card-icon bg-info"><i class="fas fa-history"></i></div><div class="card-content"><h3>Riwayat Peminjaman</h3><p class="card-value"><?php echo $stats['totalRiwayat']; ?></p></div></div>
                </div>

                <div class="interactive-table mt-4">
                    <div class="section-header"><h2>Status Peminjaman Terkini</h2></div>
                    <table class="data-table">
                        <thead><tr><th>ID</th><th>Item</th><th>Tanggal</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php if ($peminjamanTerkini->num_rows > 0): ?>
                                <?php while($p = $peminjamanTerkini->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $p['id']; ?></td>
                                        <td><?php echo htmlspecialchars($p['namaRuangan'] ?? $p['namaUnit']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($p['tanggalPinjam'])); ?></td>
                                        <td><span class="status-badge status-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">Anda belum memiliki peminjaman.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="text-center mt-3"><a href="riwayat.php" class="btn btn-outline">Lihat Semua Riwayat</a></div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const submenuTrigger = document.querySelector('.has-submenu > a');
        if (submenuTrigger) {
            submenuTrigger.addEventListener('click', function(e) {
                e.preventDefault();
                this.parentElement.classList.toggle('active');
                const submenu = this.parentElement.querySelector('.submenu');
                submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
            });
        }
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
            if (notifDropdown && notifDropdown.classList.contains('show')) {
                notifDropdown.classList.remove('show');
            }
            if (profileDropdown && profileDropdown.classList.contains('show')) {
                profileDropdown.classList.remove('show');
            }
        });
    });
    </script>
</body>
</html>