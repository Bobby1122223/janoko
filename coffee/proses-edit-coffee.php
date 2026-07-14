<?php

include '../config/koneksi.php';

$id         = $_POST['id'];
$nama       = $_POST['nama_coffee'];
$harga      = $_POST['harga'];
$deskripsi  = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];

if($gambar != ""){

    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "img/coffee/".$gambar
    );

    mysqli_query(
        $koneksi,
        "UPDATE coffee SET
        nama_coffee='$nama',
        harga='$harga',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id='$id'"
    );

}else{

    mysqli_query(
        $koneksi,
        "UPDATE coffee SET
        nama_coffee='$nama',
        harga='$harga',
        deskripsi='$deskripsi'
        WHERE id='$id'"
    );
}

header("Location: coffee.php");

?>