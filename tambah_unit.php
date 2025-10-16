<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

// Logika untuk memproses form
if (isset($_POST['tambah'])) {
    $namaUnit = cleanInput($_POST['namaUnit']);
    $kodeUnit = cleanInput($_POST['kodeUnit']);
    $prodi = cleanInput($_POST['prodi']);
    
    // [PERBAIKAN] Query INSERT tanpa kolom 'kelengkapan'
    $stmt = $conn->prepare("INSERT INTO unit (namaUnit, kodeUnit, prodi) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $namaUnit, $kodeUnit, $prodi);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Unit baru berhasil ditambahkan!";
        header("Location: manajemen_sarpras.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan unit.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Unit - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            </div>
        
        <div class="main-content">
            <div class="header"><h1>Tambah Data Unit / Peralatan Baru</h1></div>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="namaUnit">Nama Unit</label>
                        <input type="text" id="namaUnit" name="namaUnit" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="kodeUnit">Kode Unit</label>
                            <input type="text" id="kodeUnit" name="kodeUnit">
                        </div>
                        <div class="form-group">
                            <label for="prodi">Program Studi</label>
                            <input type="text" id="prodi" name="prodi">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan Unit</button>
                        <a href="manajemen_sarpras.php" class="btn btn-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>