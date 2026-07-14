<?php

include '../config/koneksi.php';

$nama       = $_POST['nama-coffee'];
$harga      = $_POST['harga'];
$deskripsi  = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];
$tmp    = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../img/coffee/".$gambar
);

$query = mysqli_query(
    $koneksi,
    "INSERT INTO coffee
    (nama_coffee,harga,deskripsi,gambar)
    VALUES
    ('$nama','$harga','$deskripsi','$gambar')"
);

if($query){
    header("Location: coffee.php");
}else{
    echo "Data gagal disimpan";
}
?>