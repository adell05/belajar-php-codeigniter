<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Mahasiswa</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id']; ?>">

    Nama: <br>
    <input type="text" name="nama" value="<?= $row['nama']; ?>"><br><br>

    NIM: <br>
    <input type="text" name="nim" value="<?= $row['nim']; ?>"><br><br>

    Jurusan: <br>
    <input type="text" name="jurusan" value="<?= $row['jurusan']; ?>"><br><br>

    Alamat: <br>
    <textarea name="alamat"><?= $row['alamat']; ?></textarea><br><br>

    <button type="submit">Update</button>
</form>