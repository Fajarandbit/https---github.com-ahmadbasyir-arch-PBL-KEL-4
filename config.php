<?php
// [PERBAIKAN] Cek apakah sesi sudah aktif sebelum memulainya.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Tampilkan semua error untuk kemudahan debugging selama pengembangan.
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Konfigurasi koneksi database
$dbHost = "localhost";
$dbUser = "root";
$dbPass = ""; // Kosongkan jika tidak ada password
$dbName = "sarpras_ti";

// Membuat koneksi ke database
$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);

// Cek koneksi dengan cara yang lebih standar dan aman
if (mysqli_connect_errno()) {
    // Hentikan eksekusi dan tampilkan pesan error yang jelas
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Atur zona waktu default untuk semua fungsi tanggal/waktu
date_default_timezone_set('Asia/Makassar'); // Menggunakan zona waktu WITA

?>