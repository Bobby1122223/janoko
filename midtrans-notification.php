<?php

include 'config/koneksi.php';

$json_result =
file_get_contents("php://input");

$result =
json_decode($json_result, true);

$order_id =
$result['order_id'];

$transaction_status =
$result['transaction_status'];

$payment_type =
$result['payment_type'];

mysqli_query(
    $koneksi,
    "UPDATE orders SET
    transaction_status='$transaction_status',
    payment_type='$payment_type'
    WHERE id='$order_id'"
);

if($transaction_status == 'settlement'){

    mysqli_query(
        $koneksi,
        "UPDATE orders
        SET status_pembayaran='Lunas'
        WHERE id='$order_id'"
    );
}