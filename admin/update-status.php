<?php

include '../config/koneksi.php';

$id = (int)$_POST['id'];

$status = $_POST['status'];

mysqli_query(
    $koneksi,
    "UPDATE orders
     SET status='$status'
     WHERE id=$id"
);

header("Location: detail.php?id=".$id);
exit;