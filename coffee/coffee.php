<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$data = mysqli_query($koneksi,"SELECT * FROM coffee");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Coffee</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<div class="dashboard-header">
    <h1>Kelola Coffee</h1>
    <a href="../dashboard.php">Kembali</a>
</div>

<div class="dashboard-content">

    <a href="tambah-coffee.php" class="btn-tambah">
        + Tambah Coffee
    </a>

    <table class="table-coffee">

        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Coffee</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no=1;
        while($row=mysqli_fetch_assoc($data)){
        ?>

        <tr>
            <td><?= $no++; ?></td>

            <td>
                <img src="../img/coffee/<?= $row['gambar']; ?>" width="80">
            </td>

            <td><?= $row['nama_coffee']; ?></td>

            <td>
                Rp <?= number_format($row['harga']); ?>
            </td>

            <td><?= $row['deskripsi']; ?></td>

            <td>
                <a href="edit-coffee.php?id=<?= $row['id']; ?>" class="btn-edit">
                    Edit
                </a>

                <a href="hapus-coffee.php?id=<?= $row['id']; ?>"
                   class="btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>