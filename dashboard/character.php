<?php
session_start();
include '../config/koneksi.php';

// ambil data character
$query = mysqli_query($conn, "SELECT * FROM characters");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Character | Demon Slayer</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="character-page">

<div class="layout">

    <!-- SIDEBAR KIRI -->
    <nav class="sidebar">
        <div class="nav-logo">Demon Slayer Character Catalog</div>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="character.php" class="active">Character</a></li>
            <li><a href="tambah_character.php">Add Character</a></li>
            <li><a href="../pages/logout.php" class="logout">Logout</a></li>
        </ul>
    </nav>

    <!-- KONTEN KANAN -->
    <div class="main-content">

    <div class="character-header">
        <h1>Character List</h1>
    </div>

    <div class="character-grid">
        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
            <div class="character-card">
                <img src="../img/<?= $row['gambar']; ?>" class="character-img">

                <h3><?= $row['nama']; ?></h3>

                <div class="btn-group">
                    <a href="detail_character.php?id=<?= $row['id']; ?>" class="btn-detail">Lihat Detail</a>
                    <a href="edit_character.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus_character.php?id=<?= $row['id']; ?>" class="btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus character ini?')">Hapus</a>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>