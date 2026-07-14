<?php

include '../config/koneksi.php';

$nama       = $_POST['nama-pastry'];
$harga      = $_POST['harga'];
$deskripsi  = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];
$tmp    = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../img/pastry/".$gambar
);

$query = mysqli_query(
    $koneksi,
    "INSERT INTO pastry
    (nama_pastry,harga,deskripsi,gambar)
    VALUES
    ('$nama','$harga','$deskripsi','$gambar')"
);

if($query){
    header("Location: pastry.php");
}else{
    echo "Data gagal disimpan";
}
?>