<?php

include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM pastry WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

unlink("img/pastry/".$row['gambar']);

mysqli_query(
    $koneksi,
    "DELETE FROM pastry WHERE id='$id'"
);

header("Location: pastry.php");

?>