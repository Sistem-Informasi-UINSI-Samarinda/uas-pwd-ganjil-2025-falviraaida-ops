<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM characters WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "Data tidak ditemukan";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Character</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<a href="character.php" class="btn-back">← Kembali ke Character List</a>

<div class="detail-container">
    <div class="detail-card">

        <!-- GAMBAR -->
        <div class="detail-image">
            <img src="../img/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
        </div>

        <!-- INFO -->
        <div class="detail-info">
            <h2><?= $row['nama']; ?></h2>

            <p><strong>Teknik Pernapasan:</strong> <?= $row['teknik_pernapasan']; ?></p>
            <p><strong>Pangkat:</strong> <?= $row['pangkat']; ?></p>
            <p><strong>Senjata:</strong> <?= $row['senjata']; ?></p>

            <p class="deskripsi">
                <?= nl2br($row['deskripsi']); ?>
            </p>
        </div>

    </div>
</div>

</body>
</html>