<?php
include 'config.php';

// Otentikasi & Otorisasi: Hanya untuk Admin/Staff
if (!isset($_SESSION['id']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['tipe'])) {
    $id = (int)$_GET['id'];
    $tipe = $_GET['tipe'];
    
    $table_name = '';
    if ($tipe == 'ruangan') {
        $table_name = 'ruangan';
    } elseif ($tipe == 'unit') {
        $table_name = 'unit';
    }

    if (!empty($table_name)) {
        // Hati-hati: Pastikan tidak ada peminjaman aktif terkait item ini sebelum menghapus
        $stmt = $conn->prepare("DELETE FROM $table_name WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Data berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus data, mungkin karena masih terkait dengan peminjaman.";
        }
    }
}

header("Location: manajemen_sarpras.php");
exit();
?>