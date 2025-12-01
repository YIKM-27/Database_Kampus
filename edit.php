<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = $conn->query("SELECT * FROM mahasiswa WHERE id=$id")->fetch_assoc();
?>

<h2>Edit Data Mahasiswa</h2>

<form action="proses_edit.php" method="POST">
    <input type="hidden" name="NIM" value="<?= $data['NIM'] ?>">
    <input type="text" name="nama" value="<?= $data['nama'] ?>"><br><br>
    <input type="text" name="fakultas" value="<?= $data['fakultas'] ?>"><br><br>
    <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>"><br><br>
    <button type="submit">Update</button>
</form>
