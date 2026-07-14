<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Beverage</title>

    <link rel="stylesheet" href="../css/tambah-produk.css">
</head>
<body>

<div class="container">

    <h2>Tambah Beverage</h2>

    <form action="proses-tambah-beverage.php"
          method="POST"
          enctype="multipart/form-data">

        <label>Nama Beverage</label>
        <input type="text" name="nama-beverage" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="5" required></textarea>

        <label>Gambar</label>
        <input type="file" name="gambar" required>

        <button type="submit">Simpan</button>

    </form>

</div>

</body>
</html>