<?php
session_start();
include '../config/koneksi.php';

$total = 0;

if(isset($_SESSION['cart']))

    foreach($_SESSION['cart'] as $id => $qty){

    $id = (int)$id;

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM coffee WHERE id=$id"
    );

    $row = mysqli_fetch_assoc($data);

    $total += $row['harga'] * $qty;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../css/checkout.css">
</head>
<body>

<div class="checkout-container">

    <h2 class="checkout-title">
        Checkout Pesanan
    </h2>

    <form action="proses-checkout.php"
      method="POST"
      class="checkout-form">

    <input
        type="text"
        name="nama"
        placeholder="Nama Lengkap/Nama Toko"
        required>

    <input
        type="text"
        name="no_hp"
        placeholder="Nomor WhatsApp"
        required>

    <select name="metode_pengambilan" required>
        <option value="Pickup">Ambil di Toko</option>
        <option value="Delivery">Di Antar</option>
    </select>

    <!-- METODE PEMBAYARAN -->

    <textarea
        name="catatan"
        placeholder="Catatan Pesanan (Opsional)">
    </textarea>

    <h3>Detail Pesanan</h3>

<div class="checkout-items">

<?php
foreach($_SESSION['cart'] as $id => $qty){

    $id = (int)$id;

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM coffee WHERE id=$id"
    );

    $item = mysqli_fetch_assoc($query);

    $subtotal = $item['harga'] * $qty;
?>

    <div class="item-row">

        <div class="item-info">

            <img
                src="../img/coffee/<?php echo $item['gambar']; ?>"
                width="70">

            <div>

                <h4>
                    <?php echo $item['nama_coffee']; ?>
                </h4>

                <small>
                    Qty : <?php echo $qty; ?>
                </small>

            </div>

        </div>

        <div class="item-price">
            Rp <?php echo number_format($subtotal,0,',','.'); ?>
        </div>

    </div>

<?php } ?>

</div>

    <div class="total-box">
        <span>Total Belanja</span>

        <span class="total-price">
            Rp <?php echo number_format($total,0,',','.'); ?>
        </span>
    </div>

<div class="payment-info">

    <strong>Metode Pembayaran:</strong>

    <p>
        Pembayaran akan diproses melalui Midtrans
        (QRIS, GoPay, ShopeePay, Transfer Bank,
        dan metode lainnya).
    </p>

</div>

    <button type="submit" class="checkout-btn">
    Lanjut ke Pembayaran
</button>

</form> 
</div>
<script src="../js/checkout.js"></script>
</body>
</html>
</body>
</html>