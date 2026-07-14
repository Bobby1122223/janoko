<?php
session_start();
include '../config/koneksi.php';

$order_id = $_GET['id'] ?? 0;

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM orders WHERE id='$order_id'"
);

$order = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil</title>

    <link rel="stylesheet" href="../css/sukses.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="success-container">

    <div class="success-icon">
        ✓
    </div>

    <h1 class="success-title">
        Pesanan Berhasil
    </h1>

    <p class="success-text">
        Terima kasih telah berbelanja di
        <strong>Janoko & Line Roastery</strong>.
        Pesanan Anda telah kami terima dan sedang menunggu proses.
    </p>

    <div class="order-number">
    Status Pembayaran :
    <strong>
        <?php
        echo $order['status_pembayaran']
        ?? 'Proses';
        ?>
    </strong>
</div>
    <a href="../index.php" class="success-btn">
        Kembali ke Beranda
    </a>
<a href="../customer/tracking.php?order=<?= $_SESSION['order_id']; ?>" class="tracking-btn">
    Lacak Pesanan
</a>
</div>

</body>
</html>