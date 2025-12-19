<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM characters WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $teknik = $_POST['teknik_pernapasan'];
    $pangkat = $_POST['pangkat'];
    $senjata = $_POST['senjata'];
    $deskripsi = $_POST['deskripsi'];

    // CEK GAMBAR
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../img/character/" . $gambar);

        $query = mysqli_query($conn, "
            UPDATE characters SET
            nama='$nama',
            teknik_pernapasan='$teknik',
            pangkat='$pangkat',
            senjata='$senjata',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id='$id'
        ");
    } else {
        // TANPA GANTI GAMBAR
        $query = mysqli_query($conn, "
            UPDATE characters SET
            nama='$nama',
            teknik_pernapasan='$teknik',
            pangkat='$pangkat',
            senjata='$senjata',
            deskripsi='$deskripsi'
            WHERE id='$id'
        ");
    }

    if ($query) {
        header("Location: character.php");
        exit;
    } else {
        echo "Gagal update data";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Character</title>

    <!-- HUBUNGKAN CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Edit Character</h2>

<form method="POST" enctype="multipart/form-data" class="form-box">
    <input type="hidden" name="id" value="<?= $row['id']; ?>">

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $row['nama']; ?>">
    </div>

    <div class="form-group">
        <label>Teknik Pernapasan</label>
        <input type="text" name="teknik_pernapasan" value="<?= $row['teknik_pernapasan']; ?>">
    </div>

    <div class="form-group">
        <label>Pangkat</label>
        <input type="text" name="pangkat" value="<?= $row['pangkat']; ?>">
    </div>

    <div class="form-group">
        <label>Senjata</label>
        <input type="text" name="senjata" value="<?= $row['senjata']; ?>">
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi"><?= $row['deskripsi']; ?></textarea>
    </div>

    <div class="form-group">
        <label>Gambar (kosongkan jika tidak diganti)</label>
        <input type="file" name="gambar">
    </div>

    <div class="form-action">
        <button type="submit" name="update" class="btn-update">Update</button>
        <a href="character.php" class="btn-cancel">Batal</a>
    </div>
</form>