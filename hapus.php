<?php
include 'koneksi.php';
$id = $_GET['NIM'];

$conn->query("DELETE FROM mahasiswa WHERE NIM=$NIM");

header("Location: index.php");
