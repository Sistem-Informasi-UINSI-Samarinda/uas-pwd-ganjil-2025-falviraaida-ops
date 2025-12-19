<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location ../pages/login.php");
    exit;
    session_start();
}
$username = $_SESSION['username'];
$nama_lengkap = $_SESSION['nama_lengkap'];
?>

<?php
include "../config/koneksi.php";

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM characters");
$data = mysqli_fetch_assoc($result);
$totalCharacter = $data['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="home-page">

    <div class="layout">
        <!-- SIDEBAR -->
       <nav class="sidebar">
            <div class="nav-logo">Demon Slayer Character Catalog</div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="character.php">Character</a></li>
                <li><a href="tambah_character.php">Add Character</a></li>
                <li><a href="../pages/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        <!-- KONTEN KANAN -->
       <div class="main-content">

    <!-- CARD JUMLAH CHARACTER -->
    <div class="stat-card">
        <h3>Total Character</h3>
        <p><?= $totalCharacter; ?></p>
    </div>

    <div class="home-text">
        <h1>Demon Slayer catalog</h1>
        <p>
            Sebuah aplikasi katalog karakter Demon Slayer yang menyajikan data 
            karakter secara terstruktur dan informatif, dilengkapi dengan 
            detail kemampuan, senjata, dan latar belakang karakter
        </p>
    </div>

    <div class="home-image">
        <img src="../img/kimetsu_banner1.jpeg" alt="Kimetsu No Yaiba">
    </div>

</div>
</body>
</html>