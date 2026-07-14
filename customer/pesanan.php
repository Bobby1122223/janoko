<?php
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya</title>
    <link rel="stylesheet" href="../css/pesanan.css">
</head>
<body>

<div class="container">

    <h2>Cari Pesanan</h2>

    <form method="POST">

        <input
            type="text"
            name="no_hp"
            placeholder="Masukkan Nomor WhatsApp"
            required>

        <button type="submit">
            Lihat Pesanan
        </button>

    </form>

<?php

if(isset($_POST['no_hp'])){

    $no_hp = mysqli_real_escape_string($koneksi,$_POST['no_hp']);

    $query = mysqli_query(
        $koneksi,
        "SELECT *
        FROM orders
        WHERE no_hp='$no_hp'
        ORDER BY id DESC"
    );

    if(mysqli_num_rows($query)==0){

        echo "<p>Tidak ada pesanan ditemukan.</p>";

    }else{

        while($row=mysqli_fetch_assoc($query)){
?>

<div class="order-card">

    <h3><?= $row['order_id']; ?></h3>

    <p>
        Total :
        Rp <?= number_format($row['total_harga'],0,",","."); ?>
    </p>

    <p>
        Pembayaran :
        <?= $row['status_pembayaran']; ?>
    </p>

    <p>
    Status :
    <?php

    if($row['status']=="Pending"){
        echo "<span class='status pending'>Pending</span>";
    }
    elseif($row['status']=="Diproses"){
        echo "<span class='status diproses'>Diproses</span>";
    }
    elseif($row['status']=="Siap Diambil"){
        echo "<span class='status siap'>Siap Diambil</span>";
    }
    elseif($row['status']=="Selesai"){
        echo "<span class='status selesai'>Selesai</span>";
    }

    ?>
</p>

    <a
        href="tracking.php?order=<?= $row['order_id']; ?>"
        class="detail-btn">

        Lihat Detail

    </a>

</div>

<?php

        }

    }

}

?>

</div>

</body>
</html>