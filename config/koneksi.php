<?php
// config/koneksi.php

$host = "localhost";
$user = "root";
$pass = "";          // default XAMPP kosong
$db   = "uas";       // sesuai database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// OPTIONAL (jangan aktifkan di production)
// echo "koneksi berhasil";
?>