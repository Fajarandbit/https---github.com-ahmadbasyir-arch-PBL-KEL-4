<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// Logika untuk Aksi (jika diperlukan di halaman ini juga)
// ... (logika approve/reject bisa ditambahkan di sini jika ingin ada aksi dari halaman ini)

// Ambil semua data peminjaman dan kelompokkan
$query_all = "SELECT p.*, m.namaLengkap, m.nim, r.namaRuangan, u.namaUnit 
              FROM peminjaman p 
              JOIN mahasiswa m ON p.idMahasiswa = m.id 
              LEFT JOIN ruangan r ON p.idRuangan = r.id 
              LEFT JOIN unit u ON p.idUnit = u.id 
              ORDER BY p.created_at DESC";
$result_all = mysqli_query($conn, $query_all);

$peminjaman = ['pending' => [], 'disetujui' => [], 'ditolak' => [], 'selesai' => []];
while ($row = mysqli_fetch_assoc($result_all)) {
    if (array_key_exists($row['status'], $peminjaman)) {
        $peminjaman[$row['status']][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Approval Peminjaman - Admin Panel</title>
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
                <li class="active"><a href="approval.php"><i class="fa-solid fa-bell"></i> Permintaan Peminjaman</a></li>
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
            <div class="header"><h1>Manajemen Permintaan Peminjaman</h1></div>
            
            <div class="tab-container">
                <div class="tab-header">
                    <button class="tab active" data-tab="pending">Menunggu <span class="badge"><?php echo count($peminjaman['pending']); ?></span></button>
                    <button class="tab" data-tab="disetujui">Disetujui <span class="badge"><?php echo count($peminjaman['disetujui']); ?></span></button>
                    <button class="tab" data-tab="ditolak">Ditolak <span class="badge"><?php echo count($peminjaman['ditolak']); ?></span></button>
                    <button class="tab" data-tab="selesai">Selesai <span class="badge"><?php echo count($peminjaman['selesai']); ?></span></button>
                </div>
                <div class="tab-content">
                    <div id="pending" class="tab-pane active">
                        <table class="data-table">
                           <thead><tr><th>Peminjam</th><th>Item</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                           <tbody>
                               <?php foreach($peminjaman['pending'] as $p): ?>
                               <tr>
                                   <td><?php echo htmlspecialchars($p['namaLengkap']); ?></td>
                                   <td><?php echo htmlspecialchars($p['namaRuangan'] ?? $p['namaUnit']); ?></td>
                                   <td><?php echo date('d M Y H:i', strtotime($p['created_at'])); ?></td>
                                   <td>
                                       <a href="dashboard admin.php?action=approve&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-success">Setujui</a>
                                       <a href="dashboard aadmin.php?action=reject&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger">Tolak</a>
                                   </td>
                               </tr>
                               <?php endforeach; ?>
                           </tbody>
                        </table>
                    </div>
                    </div>
            </div>
        </div>
    </div>
<script>
// Skrip JS untuk fungsionalitas Tab
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelector('.tab.active').classList.remove('active');
            document.querySelector('.tab-pane.active').classList.remove('active');
            this.classList.add('active');
            document.getElementById(this.dataset.tab).classList.add('active');
        });
    });
});
</script>
</body>
</html>