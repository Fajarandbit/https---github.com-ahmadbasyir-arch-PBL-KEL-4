<?php
include '../config.php';

if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idMahasiswa = $_SESSION['id'];
    $tanggalPinjam = cleanInput($_POST['tanggalPinjam']);
    $jamMulai = cleanInput($_POST['jamMulai']);
    $jamSelesai = cleanInput($_POST['jamSelesai']);
    $keperluan = cleanInput($_POST['keperluan']);
    $items = $_POST['items'] ?? [];

    if (empty($items)) {
        $_SESSION['error'] = "Anda harus menambahkan setidaknya satu item untuk dipinjam.";
        header("Location: ../peminjaman.php");
        exit();
    }

    $conn->begin_transaction();
    try {
        foreach ($items as $item) {
            // Cek apakah item dipilih
            if (empty($item['id'])) continue;

            $idRuangan = (isset($item['jenis']) && $item['jenis'] == 'ruangan') ? (int)$item['id'] : null;
            $idUnit = (isset($item['jenis']) && $item['jenis'] == 'unit') ? (int)$item['id'] : null;
            
            // Logika baru untuk menangani jenis dari input tersembunyi jika hanya satu jenis
            if (isset($_POST['jenis_item'])) {
                 if ($_POST['jenis_item'] == 'ruangan') {
                    $idRuangan = (int)$item['id'];
                    $idUnit = null;
                 } else if ($_POST['jenis_item'] == 'unit') {
                    $idUnit = (int)$item['id'];
                    $idRuangan = null;
                 }
            }


            $stmt = $conn->prepare("INSERT INTO peminjaman (idMahasiswa, idRuangan, idUnit, tanggalPinjam, jamMulai, jamSelesai, keperluan, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->bind_param("iisssss", $idMahasiswa, $idRuangan, $idUnit, $tanggalPinjam, $jamMulai, $jamSelesai, $keperluan);
            $stmt->execute();
        }
        $conn->commit();
        $_SESSION['success'] = "Pengajuan peminjaman berhasil dikirim.";
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        // Tampilkan error untuk debugging
        // $_SESSION['error'] = "Terjadi kesalahan: " . $exception->getMessage();
        $_SESSION['error'] = "Terjadi kesalahan saat mengirim pengajuan.";
    }

    // [PERBAIKAN UTAMA] Mengarahkan ke nama file yang benar
    if ($_SESSION['role'] == 'dosen') {
        header("Location: ../dashboard dosen.php");
    } else {
        header("Location: ../dashboard users.php");
    }
    exit();
}
?>