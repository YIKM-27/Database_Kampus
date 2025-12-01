<?php
include 'koneksi.php';

$NIM = $_POST['NIM'];
$nama = $_POST['nama'];
$fakultas = $_POST['fakultas'];
$jurusan = $_POST['jurusan'];

$sql = "INSERT INTO mahasiswa (NIM, nama, fakultas, jurusan) VALUES ('$NIM', '$nama', '$fakultas', '$jurusan')";
$conn->query($sql);

header("Location: index.php");
