<?php
include 'koneksi.php';
$data = $conn->query("SELECT * FROM mahasiswa");
?>

<h2>Data Mahasiswa yang sudah masuk</h2>
<a href="tambah.php">Tambah Data</a>
<br><br>

<table border="1" cellpadding="7">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Fakultas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

<?php while($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['NIM'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['fakultas'] ?></td>
        <td><?= $row['jurusan'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id'] ?>">Hapus</a>
        </td>
    </tr>
<?php } ?>

</table>
