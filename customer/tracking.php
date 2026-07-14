<?php

include '../config/koneksi.php';

if (!isset($_GET['order'])) {
    die("Order tidak ditemukan.");
}

$order_id = mysqli_real_escape_string($koneksi, $_GET['order']);

$query = mysqli_query($koneksi, "
    SELECT *
    FROM orders
    WHERE order_id = '$order_id'
");

if (mysqli_num_rows($query) == 0) {
    die("Pesanan tidak ditemukan.");
}

$order = mysqli_fetch_assoc($query);
$detail = mysqli_query(
    $koneksi,
    "SELECT
        od.qty,
        od.harga,
        c.nama_coffee,
        c.gambar
    FROM order_detail od
    JOIN coffee c
        ON od.coffee_id = c.id
    WHERE od.order_id = '".$order['id']."'
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tracking Pesanan</title>

<link rel="stylesheet" href="../css/tracking.css">

</head>

<body>

<div class="button-group">
    <a href="../index.php" class="btn-back">
        ← Kembali ke Beranda
    </a>
</div>

<div class="container">

<h2>Tracking Pesanan</h2>

<div class="card">

<p>
<b>Order ID :</b>
<?= $order['order_id']; ?>
</p>

<p>
<b>Nama :</b>
<?= $order['nama']; ?>
</p>

<p>
<b>No HP :</b>
<?= $order['no_hp']; ?>
</p>

<p>
<b>Metode Pengambilan :</b>
<?= $order['metode_pengambilan']; ?>
</p>

<p>
<b>Total :</b>

Rp <?= number_format($order['total_harga'],0,",","."); ?>

</p>

<p>
<b>Status Pembayaran :</b>

<?= $order['status_pembayaran']; ?>

</p>

<p>
    <b>Status Pesanan :</b>
    <?php

$estimasi = "";

if($order['status']=="Pending"){

    $estimasi = "Menunggu konfirmasi pembayaran.";

}elseif($order['status']=="Diproses"){

    $estimasi = "Pesanan sedang dibuat (±15-20 menit).";

}elseif($order['status']=="Siap Diambil"){

    $estimasi = "Pesanan sudah siap diambil.";

}elseif($order['status']=="Sedang Dikirim"){

    $estimasi = "Kurir sedang menuju lokasi Anda.";

}elseif($order['status']=="Selesai"){

    $estimasi = "Pesanan telah selesai.";

}

?>

<div class="estimasi-box">

    <div class="estimasi-icon">
        ⏰
    </div>

    <div class="estimasi-text">

        <h4>Estimasi Pesanan</h4>

        <p><?= $estimasi; ?></p>

    </div>

</div>

    <?php

    if($order['status']=="Pending"){

        echo "<span class='status pending'>Pending</span>";

    }elseif($order['status']=="Diproses"){

        echo "<span class='status diproses'>Diproses</span>";

    }elseif($order['status']=="Siap Diambil"){

        echo "<span class='status siap'>Siap Diambil</span>";

    }elseif($order['status']=="Sedang Dikirim"){

        echo "<span class='status kirim'>Sedang Dikirim</span>";

    }elseif($order['status']=="Selesai"){

        echo "<span class='status selesai'>Selesai</span>";

    }

    ?>

</p>

<?php

$status = $order['status'];

$step1 = "";
$step2 = "";
$step3 = "";
$step4 = "";

if($status == "Pending"){

    $step1 = "active";

}elseif($status == "Diproses"){

    $step1 = "active";
    $step2 = "active";

}elseif($status == "Siap Diambil"){

    $step1 = "active";
    $step2 = "active";
    $step3 = "active";

}elseif($status == "Selesai"){

    $step1 = "active";
    $step2 = "active";
    $step3 = "active";
    $step4 = "active";

}

?>

<div class="tracking-status">

    <div class="step active">
        <div class="circle">1</div>
        <span>Pending</span>
    </div>

    <div class="line active"></div>

    <div class="step active">
        <div class="circle">2</div>
        <span>Diproses</span>
    </div>

    <div class="line"></div>

    <div class="step">
        <div class="circle">3</div>
        <span>Siap Diambil</span>
    </div>

    <div class="line"></div>

    <div class="step">
        <div class="circle">4</div>
        <span>Selesai</span>
    </div>


</div>

<h3>Daftar Pesanan</h3>

<?php while($item = mysqli_fetch_assoc($detail)){ ?>

<div class="menu-item">

    <img src="../img/coffee/<?php echo $item['gambar']; ?>" width="70">

    <div class="menu-info">

        <h4><?php echo $item['nama_coffee']; ?></h4>

        <p>
            Qty :
            <?php echo $item['qty']; ?>
        </p>

        <p>
            Rp
            <?php echo number_format($item['harga'],0,",","."); ?>
        </p>

    </div>

</div>

<?php } ?>

<?php

if(
    $order['status']=="Siap Diambil" ||
    $order['status']=="Sedang Dikirim"
){

?>

<form action="selesai.php" method="POST">

    <input
        type="hidden"
        name="id"
        value="<?= $order['id']; ?>">

    <button
    type="submit"
    class="selesai-btn"
    onclick="return confirm('Apakah Anda yakin pesanan sudah diterima?')">

    Pesanan Diterima

</button>

</form>

<?php

}elseif($order['status']=="Selesai"){

?>

<div class="order-finish">

    <h3>✅ Pesanan telah selesai.</h3>

    <p>
        Terima kasih telah berbelanja di
        <strong>Janoko & Lineroastery</strong>.
    </p>

    <p>
        Semoga kopi kami dapat menemani hari Anda.
        Sampai jumpa pada pesanan berikutnya. ☕
    </p>

    <a
        href="review.php?id=<?= $order['id']; ?>"
        class="review-btn">

        ⭐ Beri Penilaian

    </a>

</div>

<?php

}

?>

</div>

</div>

</body>

</html>