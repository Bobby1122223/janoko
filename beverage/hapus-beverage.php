<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM beverage WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

unlink("img/beverage/".$row['gambar']);

mysqli_query(
    $koneksi,
    "DELETE FROM beverage WHERE id='$id'"
);

header("Location: beverage.php");

?>