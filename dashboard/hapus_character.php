<?php
include "../config/koneksi.php";

// CEK APAKAH ID ADA
if (!isset($_GET['id'])) {
    header("Location: character.php");
    exit;
}

$id = $_GET['id'];

// Ambil gambar
$data = mysqli_query($conn, "SELECT gambar FROM characters WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if ($row) {
    $gambar = $row['gambar'];

    // Hapus data dari database
    mysqli_query($conn, "DELETE FROM characters WHERE id='$id'");

    // Hapus file gambar (jika ada)
    $path = "../img/" . $gambar;
    if (file_exists($path)) {
        unlink($path);
    }
}

header("Location: character.php");
exit;