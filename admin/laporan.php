<?php
include '../config/koneksi.php';



$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');


$data = mysqli_query(
    $koneksi,
    "SELECT * FROM orders
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    ORDER BY tanggal DESC"
);


$totalPendapatan = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT SUM(total_harga) AS total
    FROM orders
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'"
));



$totalPesanan = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jumlah
    FROM orders
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'"
));


$totalPending = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jumlah
    FROM orders
    WHERE status='Pending'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'"
));



$totalDiproses = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jumlah
    FROM orders
    WHERE status='Diproses'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'"
));


$totalSelesai = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jumlah
    FROM orders
    WHERE status='Selesai'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'"
));
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Laporan Penjualan</title>

    <link rel="stylesheet" href="../css/laporan.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<div class="container">
    <div class="header">

    <h2>
        Laporan Penjualan
    </h2>

    <a href="../dashboard.php" class="back-btn">
        Kembali
    </a>

</div>

<div class="filter-box">

    <form method="GET" class="filter-form">

        <select name="bulan">

            <?php

            $namaBulan = [
                1=>"Januari",
                2=>"Februari",
                3=>"Maret",
                4=>"April",
                5=>"Mei",
                6=>"Juni",
                7=>"Juli",
                8=>"Agustus",
                9=>"September",
                10=>"Oktober",
                11=>"November",
                12=>"Desember"
            ];

            foreach($namaBulan as $angka=>$nama){

                $selected = ($bulan==$angka) ? "selected" : "";

                echo "<option value='$angka' $selected>$nama</option>";

            }

            ?>

        </select>

        <select name="tahun">

            <?php

            for($i=date('Y'); $i>=2024; $i--){

                $selected = ($tahun==$i) ? "selected" : "";

                echo "<option value='$i' $selected>$i</option>";

            }

            ?>

        </select>

        <button type="submit">
            Filter
        </button>

    </form>

</div>

<div class="cards">

    <div class="card">

        <h4>Total Pendapatan</h4>

        <h2>
            Rp <?= number_format($totalPendapatan['total'] ?? 0,0,',','.'); ?>
        </h2>

    </div>

    <div class="card">

        <h4>Total Pesanan</h4>

        <h2>
            <?= $totalPesanan['jumlah']; ?>
        </h2>

    </div>

    <div class="card">

        <h4>Pending</h4>

        <h2>
            <?= $totalPending['jumlah']; ?>
        </h2>

    </div>

    <div class="card">

        <h4>Diproses</h4>

        <h2>
            <?= $totalDiproses['jumlah']; ?>
        </h2>

    </div>

    <div class="card">

        <h4>Selesai</h4>

        <h2>
            <?= $totalSelesai['jumlah']; ?>
        </h2>

    </div>

</div>