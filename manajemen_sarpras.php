<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// Logika untuk Tambah/Edit/Hapus data Sarpras (disederhanakan, bisa dikembangkan)
// ...

// Ambil data semua ruangan
$ruangan = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY namaRuangan ASC");

// Ambil data semua unit
$unit = mysqli_query($conn, "SELECT * FROM unit ORDER BY namaUnit ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Sarpras - Admin Panel</title>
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
                <li><a href="riwayat_global.php"><i class="fa-solid fa-history"></i> Riwayat Global</a></li>
                <li class="nav-title">Manajemen Data</li>
                <li class="active"><a href="manajemen_sarpras.php"><i class="fa-solid fa-boxes-stacked"></i> Data Sarpras</a></li>
                <li><a href="manajemen_user.php"><i class="fa-solid fa-users"></i> Data Pengguna</a></li>
                <li class="nav-title">Lainnya</li>
                <li><a href="laporan.php"><i class="fa-solid fa-file-alt"></i> Buat Laporan</a></li>
                <li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Kirim Pengumuman</a></li>
                <li><a href="log_aktivitas.php"><i class="fas fa-clipboard-list"></i> Log Aktivitas</a></li>
                <li><a href="proses/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header"><h1>Manajemen Data Sarpras</h1></div>

            <div class="interactive-table">
                <div class="section-header"><h2>Data Ruangan</h2><a href="tambah_ruangan.php" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Ruangan</a></div>
                <table class="data-table">
                    <thead><tr><th>Nama Ruangan</th><th>Kapasitas</th><th>Lokasi</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php while($r = mysqli_fetch_assoc($ruangan)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['namaRuangan']); ?></td>
                            <td><?php echo htmlspecialchars($r['kapasitas']); ?></td>
                            <td><?php echo htmlspecialchars($r['lokasi']); ?></td>
                            <td>
                                <a href="edit_ruangan.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus_sarpras.php?tipe=ruangan&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="interactive-table mt-4">
                <div class="section-header"><h2>Data Unit/Peralatan</h2><a href="tambah_unit.php" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Unit</a></div>
                <table class="data-table">
                    <thead><tr><th>Nama Unit</th><th>Kode</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php while($u = mysqli_fetch_assoc($unit)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u['namaUnit']); ?></td>
                            <td><?php echo htmlspecialchars($u['kodeUnit']); ?></td>
                            <td>
                                <a href="edit_unit.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus_sarpras.php?tipe=unit&id=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>