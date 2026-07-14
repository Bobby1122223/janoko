<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM coffee WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Coffee</title>

    <link rel="stylesheet" href="../css/edit-product.css">
</head>
<body>

<div class="edit-container">

    <h1>Edit Coffee</h1>

    <form action="proses-edit-coffee.php"
          method="POST"
          enctype="multipart/form-data"
          class="edit-form">

        <input
            type="hidden"
            name="id"
            value="<?= $row['id']; ?>">

        <label>Nama Coffee</label>
        <input
            type="text"
            name="nama_coffee"
            value="<?= $row['nama_coffee']; ?>"
            required>

        <label>Harga</label>
        <input
            type="number"
            name="harga"
            value="<?= $row['harga']; ?>"
            required>

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            rows="5"><?= trim($row['deskripsi']); ?></textarea>

        <label>Gambar Saat Ini</label>

        <div class="image-preview">
            <img
                src="../img/coffee/<?= $row['gambar']; ?>"
                alt="Coffee">
        </div>

        <label>Ganti Gambar</label>

        <input
            type="file"
            name="gambar">

        <div class="button-group">

            <a href="coffee.php" class="btn-back">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Update Coffee
            </button>

        </div>

    </form>

</div>

</body>
</html>