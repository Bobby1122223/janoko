<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$data = mysqli_query($koneksi,"SELECT * FROM beverage");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Beverage</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<div class="dashboard-header">
    <h1>Kelola Beverage</h1>
    <a href="../dashboard.php">Kembali</a>
</div>

<div class="dashboard-content">

    <a href="tambah-beverage.php" class="btn-tambah">
        + Tambah Beverage
    </a>

    <table class="table-coffee">

        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Beverage</th>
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
                <img src="../img/beverage/<?= $row['gambar']; ?>" width="80">
            </td>

            <td><?= $row['nama_beverage']; ?></td>

            <td>
                Rp <?= number_format($row['harga']); ?>
            </td>

            <td><?= $row['deskripsi']; ?></td>

            <td>
                <a href="edit-beverage.php?id=<?= $row['id']; ?>" class="btn-edit">
                    Edit
                </a>

                <a href="hapus-beverage.php?id=<?= $row['id']; ?>"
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