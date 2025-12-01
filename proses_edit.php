<?php
include 'koneksi.php';

$NIM = $_POST['NIM'];
$nama = $_POST['nama'];
$fakultas = $_POST['fakultas'];
$jurusan = $_POST['jurusan'];

$sql = "UPDATE mahasiswa SET nama='$nama', fakultas='$fakultas', jurusan='$jurusan' WHERE NIM=$NIM";
$conn->query($sql);

header("Location: index.php");
