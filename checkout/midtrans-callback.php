<?php

include '../config/koneksi.php';
require_once '../config/midtrans.php';

$json_result = file_get_contents("php://input");
file_put_contents(
    'midtrans-log.txt',
    date('Y-m-d H:i:s')."\n".$json_result."\n\n",
    FILE_APPEND
);
$result = json_decode($json_result);

if(!$result){
    http_response_code(400);
    exit;
}

$order_id = $result->order_id;
$transaction_status = $result->transaction_status;
$payment_type = $result->payment_type;
$transaction_id = $result->transaction_id;

$status_pembayaran = 'Pending';

if(
    $transaction_status == 'settlement' ||
    $transaction_status == 'capture'
){
    $status_pembayaran = 'Paid';
}
elseif($transaction_status == 'pending'){
    $status_pembayaran = 'Pending';
}
elseif(
    $transaction_status == 'expire' ||
    $transaction_status == 'cancel' ||
    $transaction_status == 'deny'
){
    $status_pembayaran = 'Failed';
}

mysqli_query(
    $koneksi,
    "UPDATE orders SET
    status_pembayaran='$status_pembayaran',
    transaction_id='$transaction_id',
    payment_type='$payment_type',
    transaction_status='$transaction_status'
    WHERE id='$order_id'"
);

http_response_code(200);
echo "OK";