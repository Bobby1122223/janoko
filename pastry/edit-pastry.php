<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM pastry WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(!$row){
    echo "Data pastry tidak ditemukan";
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/edit-product.css">
    <title>Edit Pastry</title>
</head>
<body>

<div class="edit-container">

    <h1>Edit Pastry</h1>

    <form action="proses-edit-pastry.php"
          method="POST"
          enctype="multipart/form-data"
          class="edit-form">

        <input type="hidden"
               name="id"
               value="<?= $row['id']; ?>">

        <label>Nama Pastry</label>

        <input type="text"
               name="nama_pastry"
               value="<?= $row['nama_pastry']; ?>"
               required>

        <label>Harga</label>

        <input type="number"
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
                src="../img/pastry/<?= $row['gambar']; ?>"
                alt="Pastry">

        </div>

        <label>Ganti Gambar</label>

        <input
            type="file"
            name="gambar">

        <div class="button-group">

            <a href="pastry.php"
               class="btn-back">
                Kembali
            </a>

            <button
                type="submit"
                class="btn-save">
                Update Pastry
            </button>

        </div>

    </form>

</div>

</body>
</html>