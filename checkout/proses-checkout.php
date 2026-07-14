<?php

session_start();
include '../config/koneksi.php';
require_once '../config/midtrans.php';

if(
    !isset($_SESSION['cart']) ||
    empty($_SESSION['cart'])
){
    header("Location: ../index.php");
    exit;
}

$nama = $_POST['nama'];
$no_hp = $_POST['no_hp'];
$metode_pengambilan = $_POST['metode_pengambilan'];
$catatan = $_POST['catatan'] ?? '';
$total = 0;

foreach($_SESSION['cart'] as $id => $qty){

    $id = (int)$id;

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM coffee WHERE id=$id"
    );

    $row = mysqli_fetch_assoc($data);

    $total += $row['harga'] * $qty;
}

$result = mysqli_query(
    $koneksi,
    "INSERT INTO orders
    (
        nama,
        no_hp,
        metode_pengambilan,
        metode_pembayaran,
        catatan,
        total_harga,
        status_pembayaran
    )
    VALUES
    (
        '$nama',
        '$no_hp',
        '$metode_pengambilan',
        'Midtrans',
        '$catatan',
        '$total',
        'Pending'
    )"
);

if(!$result){
    die("Error Database: " . mysqli_error($koneksi));
}

$order_id = mysqli_insert_id($koneksi);
$order_code = "ORDER-" . $order_id;

mysqli_query(
    $koneksi,
    "UPDATE orders
     SET order_id='$order_code'
     WHERE id='$order_id'"
);

$params = [
    'transaction_details' => [
        'order_id' => $order_code,
        'gross_amount' => $total
    ],
    'customer_details' => [
        'first_name' => $nama,
        'phone' => $no_hp
    ]
];

$snapToken = \Midtrans\Snap::getSnapToken($params);

$_SESSION['snapToken'] = $snapToken;
$_SESSION['order_id'] = $order_code;

foreach($_SESSION['cart'] as $id => $qty){

    $id = (int)$id;

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM coffee WHERE id=$id"
    );

    $row = mysqli_fetch_assoc($data);

    mysqli_query(
        $koneksi,
        "INSERT INTO order_detail
        (order_id, coffee_id, qty, harga)
        VALUES
        ('$order_id','$id','$qty','".$row['harga']."')"
    );
}

unset($_SESSION['cart']);

header("Location: payment.php");
exit;