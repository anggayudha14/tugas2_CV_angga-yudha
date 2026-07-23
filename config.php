<?php
// ============================================
// Koneksi Database
// Tugas 2 - Pemrograman Internet
// ============================================

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cv_db";

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>
