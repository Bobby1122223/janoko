<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM coffee WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

unlink("img/coffee/".$row['gambar']);

mysqli_query(
    $koneksi,
    "DELETE FROM coffee WHERE id='$id'"
);

header("Location: coffee.php");

?>