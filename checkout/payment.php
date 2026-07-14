<?php
session_start();

if(!isset($_SESSION['snapToken'])){
    header("Location: ../index.php");
    exit;
}

$snapToken = $_SESSION['snapToken'];
$order_id = $_SESSION['order_id'];
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pembayaran Pesanan</title>

<link rel="stylesheet" href="../css/payment.css">

<script
src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="Mid-client-GHgC1RHJDgehRCY0">
</script>

</head>

<body>

<div class="payment-container">

    <div class="payment-icon">
        ☕
    </div>

    <h2 class="payment-title">
        Pembayaran Pesanan
    </h2>

    <p class="payment-text">
        Pesanan Anda berhasil dibuat.
        Silakan lanjutkan pembayaran melalui Midtrans.
    </p>

    <div class="order-info">

        <p>
            Nomor Pesanan :
            <strong>#<?= $order_id ?></strong>
        </p>

        <p>
            Status :
            <strong>Menunggu Pembayaran</strong>
        </p>

    </div>

    <button
        id="pay-button"
        class="pay-btn">

        Bayar Sekarang
    </button>

    <div class="secure-info">
        🔒 Pembayaran Aman dengan Midtrans
    </div>

</div>

<script>

document
.getElementById('pay-button')
.addEventListener('click', function(){

    snap.pay('<?= $snapToken ?>', {

        onSuccess: function(result){

            console.log(result);

            window.location =
            'sukses.php?id=<?= $order_id ?>';

        },

        onPending: function(result){

            console.log(result);

            alert('Pembayaran sedang menunggu konfirmasi');

        },

        onError: function(result){

            console.log(result);

            alert('Pembayaran gagal');

        },

        onClose: function(){

            alert('Anda menutup popup pembayaran');

        }

    });

});

</script>

</body>
</html>