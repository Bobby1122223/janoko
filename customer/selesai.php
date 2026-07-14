<?php

include '../config/koneksi.php';

if(isset($_POST['id'])){

    $id = (int)$_POST['id'];

    mysqli_query(
        $koneksi,
        "UPDATE orders
         SET status='Selesai'
         WHERE id='$id'"
    );

    header("Location: pesanan.php");
    exit;
}