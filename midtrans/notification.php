<?php

require_once '../vendor/autoload.php';
require_once '../config/koneksi.php';
require_once '../config/midtrans.php'; // gunakan konfigurasi yang sudah dibuat

$notif = new \Midtrans\Notification();

$order_id = $notif->order_id;
$transaction_status = $notif->transaction_status;
$payment_type = $notif->payment_type;
$transaction_id = $notif->transaction_id;

// Default
$status_pembayaran = "Pending";
$status_pesanan = "Menunggu Pembayaran";

// Status pembayaran berhasil
if ($transaction_status == "settlement") {

    $status_pembayaran = "Lunas";
    $status_pesanan = "Diproses";

}

// Khusus kartu kredit
elseif ($transaction_status == "capture") {

    $status_pembayaran = "Lunas";
    $status_pesanan = "Diproses";

}

// Belum dibayar
elseif ($transaction_status == "pending") {

    $status_pembayaran = "Pending";
    $status_pesanan = "Menunggu Pembayaran";

}

// Pembayaran kadaluarsa
elseif ($transaction_status == "expire") {

    $status_pembayaran = "Expired";
    $status_pesanan = "Dibatalkan";

}

// Dibatalkan
elseif ($transaction_status == "cancel") {

    $status_pembayaran = "Dibatalkan";
    $status_pesanan = "Dibatalkan";

}

// Ditolak
elseif ($transaction_status == "deny") {

    $status_pembayaran = "Ditolak";
    $status_pesanan = "Dibatalkan";

}

mysqli_query($koneksi,"
    UPDATE orders SET
        status='$status_pesanan',
        status_pembayaran='$status_pembayaran',
        transaction_status='$transaction_status',
        transaction_id='$transaction_id',
        payment_type='$payment_type'
    WHERE order_id='$order_id'
");