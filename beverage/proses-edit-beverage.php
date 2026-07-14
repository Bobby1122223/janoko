<?php

include '../config/koneksi.php';

$id         = $_POST['id'];
$nama       = $_POST['nama_beverage'];
$harga      = $_POST['harga'];
$deskripsi  = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];

if($gambar != ""){

    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "img/beverage/".$gambar
    );

    mysqli_query(
        $koneksi,
        "UPDATE beverage SET
        nama_beverage='$nama',
        harga='$harga',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id='$id'"
    );

}else{

    mysqli_query(
        $koneksi,
        "UPDATE beverage SET
        nama_beverage='$nama',
        harga='$harga',
        deskripsi='$deskripsi'
        WHERE id='$id'"
    );
}

header("Location: beverage.php");

?>