<?php
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = $_POST['nama'];
    $teknik_pernapasan = $_POST['teknik_pernapasan'];
    $pangkat = $_POST['pangkat'];
    $senjata = $_POST['senjata'];
    $deskripsi = $_POST['deskripsi'];

    // ==== AMBIL GAMBAR ====
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $folder = "../img/character/";
    move_uploaded_file($tmp, $folder . $gambar);

    // ==== SIMPAN KE DATABASE ====
    $query = mysqli_query($conn, "
        INSERT INTO characters
        (nama, gambar, teknik_pernapasan, pangkat, senjata, deskripsi)
        VALUES
        ('$nama', '$gambar', '$teknik_pernapasan', '$pangkat', '$senjata', '$deskripsi')
    ");

    if ($query) {
        header("Location: character.php");
        exit;
    } else {
        echo "Gagal menyimpan data";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Character</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2 class="page-title">Add Character</h2>

<div class="form-wrapper">
    <form action="tambah_character.php" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Gambar</label>
            <input type="file" name="gambar" required>
        </div>

        <div class="form-group">
            <label>Teknik Pernapasan</label>
            <input type="text" name="teknik_pernapasan">
        </div>

        <div class="form-group">
            <label>Pangkat</label>
            <input type="text" name="pangkat">
        </div>

        <div class="form-group">
            <label>Senjata</label>
            <input type="text" name="senjata">
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"></textarea>
        </div>

        <button type="submit" name="simpan">Simpan</button>
        <button type="submit" name="simpan" class="btn-simpan">Simpan</button>

    <a href="character.php" class="btn-kembali" style="float:right;">✖ Keluar</a>

    </form>
</div>

</body>
</html>