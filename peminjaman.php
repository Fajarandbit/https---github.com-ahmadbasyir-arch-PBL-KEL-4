<?php
include 'config.php';

// Otentikasi & Otorisasi
if (!isset($_SESSION['id']) || in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['id'];
$userRole = $_SESSION['role'];
$userNama = $_SESSION['namaLengkap'];

// Ambil inisial nama untuk avatar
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

// Logika untuk halaman peminjaman
$jenisPeminjaman = isset($_GET['jenis']) ? $_GET['jenis'] : 'ruangan';
if ($jenisPeminjaman == 'ruangan') {
    $ruanganList = mysqli_fetch_all(mysqli_query($conn, "SELECT id, namaRuangan FROM ruangan ORDER BY namaRuangan ASC"), MYSQLI_ASSOC);
    $ruanganJson = json_encode($ruanganList);
    $unitJson = json_encode([]);
} else {
    $unitList = mysqli_fetch_all(mysqli_query($conn, "SELECT id, namaUnit FROM unit ORDER BY namaUnit ASC"), MYSQLI_ASSOC);
    $unitJson = json_encode($unitList);
    $ruanganJson = json_encode([]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Peminjaman <?php echo ucfirst($jenisPeminjaman); ?> - Sarpras TI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar <?php echo ($userRole == 'dosen') ? 'sidebar-dosen' : 'sidebar-mahasiswa'; ?>">
            <div class="sidebar-header"><h2>Sarpras TI</h2></div>
            <div class="sidebar-user">
                <div class="user-avatar"><i class="fas <?php echo ($userRole == 'dosen') ? 'fa-user-tie' : 'fa-user-graduate'; ?>"></i></div>
                <div class="user-info"><h3><?php echo htmlspecialchars($userNama); ?></h3><p><?php echo ucfirst($userRole); ?></p></div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="<?php echo ($userRole == 'dosen') ? 'dashboard dosen.php' : 'dashboard users.php'; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="has-submenu active">
                    <a href="#"><i class="fas fa-plus-circle"></i> Ajukan Peminjaman</a>
                    <ul class="submenu" style="display: block;">
                        <li class="<?php echo ($jenisPeminjaman == 'ruangan') ? 'active' : ''; ?>"><a href="peminjaman.php?jenis=ruangan"><i class="fas fa-door-open"></i> Ruangan</a></li>
                        <li class="<?php echo ($jenisPeminjaman == 'unit') ? 'active' : ''; ?>"><a href="peminjaman.php?jenis=unit"><i class="fas fa-toolbox"></i> Unit</a></li>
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
                <div class="section-header"><h1>Formulir Peminjaman <?php echo ucfirst($jenisPeminjaman); ?></h1></div>
                <div class="form-container">
                    <form method="POST" action="proses/tambah_peminjaman.php">
                        <input type="hidden" name="jenis_item" value="<?php echo $jenisPeminjaman; ?>">
                        <div id="items-container"></div>
                        <button type="button" id="tambahItemBtn" class="btn-tambah-item"><i class="fas fa-plus"></i> Tambah <?php echo ucfirst($jenisPeminjaman); ?></button>
                        <hr>
                        <div class="form-row">
                            <div class="form-group"><label for="tanggalPinjam">Tanggal Peminjaman</label><input type="date" id="tanggalPinjam" name="tanggalPinjam" required></div>
                            <div class="form-group"><label for="jamMulai">Jam Mulai</label><input type="time" id="jamMulai" name="jamMulai" required></div>
                            <div class="form-group"><label for="jamSelesai">Jam Selesai</label><input type="time" id="jamSelesai" name="jamSelesai" required></div>
                        </div>
                        <div class="form-group"><label for="keperluan">Keperluan</label><textarea id="keperluan" name="keperluan" rows="4" required></textarea></div>
                        <div class="form-actions"><button type="submit" class="btn btn-primary">Kirim Pengajuan</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const itemsContainer = document.getElementById('items-container');
        const tambahItemBtn = document.getElementById('tambahItemBtn');
        let itemCounter = 0;
        const jenisPeminjaman = '<?php echo $jenisPeminjaman; ?>';
        const dataList = (jenisPeminjaman === 'ruangan') ? <?php echo $ruanganJson; ?> : <?php echo $unitJson; ?>;

        function createItemElement(index) {
            const div = document.createElement('div');
            div.className = 'item-peminjaman';
            // [PERBAIKAN] Label dinamis
            const labelTeks = (jenisPeminjaman === 'ruangan') ? 'Nama Ruangan' : 'Nama Unit';
            div.innerHTML = `
                <div class="form-group" style="flex: 1;">
                    <label for="item_id_${index}">${labelTeks}</label>
                    <select id="item_id_${index}" name="items[${index}][id]" class="item-select" required>
                        <option value="">-- Pilih --</option>
                    </select>
                </div>
                <button type="button" class="btn-hapus"><i class="fas fa-trash"></i></button>`;
            
            const itemSelect = div.querySelector('.item-select');
            dataList.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.namaRuangan || item.namaUnit;
                itemSelect.appendChild(option);
            });
            return div;
        }

        tambahItemBtn.addEventListener('click', () => {
            itemsContainer.appendChild(createItemElement(itemCounter++));
        });

        itemsContainer.addEventListener('click', e => {
            if (e.target.closest('.btn-hapus')) {
                e.target.closest('.item-peminjaman').remove();
            }
        });

        tambahItemBtn.click();
        document.getElementById('tanggalPinjam').min = new Date().toISOString().split("T")[0];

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