<?php

include '../config/koneksi.php';

$nama       = $_POST['nama-beverage'];
$harga      = $_POST['harga'];
$deskripsi  = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];
$tmp    = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../img/menu/".$gambar
);

$query = mysqli_query(
    $koneksi,
    "INSERT INTO beverage
    (nama_beverage,harga,deskripsi,gambar)
    VALUES
    ('$nama','$harga','$deskripsi','$gambar')"
);

if($query){
    header("Location: beverage.php");
}else{
    echo "Data gagal disimpan";
}
?>