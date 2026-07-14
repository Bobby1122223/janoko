<?php

include '../config/koneksi.php';

$id = (int)$_GET['id'];

$order = mysqli_query(
    $koneksi,
    "SELECT * FROM orders WHERE id=$id"
);

$dataOrder = mysqli_fetch_assoc($order);

$detail = mysqli_query(
    $koneksi,
    "SELECT
        order_detail.*,
        coffee.nama_coffee
     FROM order_detail
     JOIN coffee
     ON order_detail.coffee_id = coffee.id
     WHERE order_detail.order_id=$id"
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>
    <link rel="stylesheet" href="../css/detail.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<body>

<div class="container">

    <h2 class="page-title">
        Detail Pesanan #<?php echo $id; ?>
    </h2>

    <div class="card">

        <div class="info-row">
            <span class="info-label">Nama :</span>
            <?php echo $dataOrder['nama']; ?>
        </div>

        <div class="info-row">
            <span class="info-label">No HP :</span>
            <?php echo $dataOrder['no_hp']; ?>
        </div>

        <div class="info-row">
            <span class="info-label">Metode Pembayaran :</span>
            <?php echo $dataOrder['metode_pembayaran']; ?>
        </div>

        <div class="info-row">
            <span class="info-label">Total :</span>
            Rp <?php echo number_format($dataOrder['total_harga'],0,',','.'); ?>
        </div>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($detail)){ ?>

            <tr>

                <td>
                    <?php echo $row['nama_coffee']; ?>
                </td>

                <td>
                    <?php echo $row['qty']; ?>
                </td>

                <td class="price">
                    Rp <?php echo number_format($row['harga'],0,',','.'); ?>
                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="status-form">

        <h3>Update Status Pesanan</h3>

        <form action="update-status.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?php echo $id; ?>">

            <select name="status">

                <option value="Pending">Pending</option>

                <option value="Diproses">Diproses</option>

                <option value="Selesai">Selesai</option>

                <option value="Dibatalkan">Dibatalkan</option>

            </select>

            <button
                type="submit"
                class="btn-update">
                Update Status
            </button>

        </form>

    </div>

    <a href="orders.php" class="back-btn">
        Kembali ke Daftar Pesanan
    </a>

</div>

</body>
</body>
</html>