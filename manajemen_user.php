<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// Ambil semua data pengguna dari tabel mahasiswa
$query_users = "SELECT id, namaLengkap, username, email, nim, role, prodi 
                FROM mahasiswa 
                ORDER BY role, namaLengkap ASC";
$result_users = mysqli_query($conn, $query_users);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengguna - Admin Panel</title>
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
                <li><a href="manajemen_sarpras.php"><i class="fa-solid fa-boxes-stacked"></i> Data Sarpras</a></li>
                <li class="active"><a href="manajemen_user.php"><i class="fa-solid fa-users"></i> Data Pengguna</a></li>
                <li class="nav-title">Lainnya</li>
                <li><a href="laporan.php"><i class="fa-solid fa-file-alt"></i> Buat Laporan</a></li>
                <li><a href="pengumuman.php"><i class="fa-solid fa-bullhorn"></i> Kirim Pengumuman</a></li>
                <li><a href="log_aktivitas.php"><i class="fas fa-clipboard-list"></i> Log Aktivitas</a></li>
                <li><a href="proses/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header"><h1>Manajemen Data Pengguna</h1></div>
            
            <div class="interactive-table">
                <div class="section-header">
                    <h2>Semua Pengguna Terdaftar</h2>
                    <a href="tambah_user.php" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Pengguna</a>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>NIM/NIP</th>
                                <th>Peran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result_users) > 0): ?>
                                <?php while($user = mysqli_fetch_assoc($result_users)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['namaLengkap']); ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['nim']); ?></td>
                                        <td><span class="status-badge status-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                        <td>
                                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="hapus_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">Belum ada pengguna yang terdaftar.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>