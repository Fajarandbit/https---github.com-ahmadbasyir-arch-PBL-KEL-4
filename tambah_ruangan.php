<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// Logika untuk memproses form
if (isset($_POST['tambah'])) {
    $namaRuangan = cleanInput($_POST['namaRuangan']);
    $kodeRuangan = cleanInput($_POST['kodeRuangan']);
    $kapasitas = (int)$_POST['kapasitas'];
    $lokasi = cleanInput($_POST['lokasi']);
    $prodi = cleanInput($_POST['prodi']);
    
    $stmt = $conn->prepare("INSERT INTO ruangan (namaRuangan, kodeRuangan, kapasitas, lokasi, prodi) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $namaRuangan, $kodeRuangan, $kapasitas, $lokasi, $prodi);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Ruangan baru berhasil ditambahkan!";
        header("Location: manajemen_sarpras.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan ruangan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ruangan - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            </div>
        
        <div class="main-content">
            <div class="header"><h1>Tambah Data Ruangan Baru</h1></div>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="namaRuangan">Nama Ruangan</label>
                        <input type="text" id="namaRuangan" name="namaRuangan" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="kodeRuangan">Kode Ruangan</label>
                            <input type="text" id="kodeRuangan" name="kodeRuangan">
                        </div>
                        <div class="form-group">
                            <label for="kapasitas">Kapasitas</label>
                            <input type="number" id="kapasitas" name="kapasitas" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="lokasi">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" required>
                    </div>
                     <div class="form-group">
                        <label for="prodi">Program Studi</label>
                        <input type="text" id="prodi" name="prodi" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan Ruangan</button>
                        <a href="manajemen_sarpras.php" class="btn btn-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>