<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div class="dashboard-header">
    <h1>Admin Dashboard</h1>
    <a href="logout.php">Logout</a>
</div>

<div class="dashboard-content">

    <div class="welcome-card">
        <h2>Selamat Datang</h2>
        <p>
            <?php echo $_SESSION['username']; ?>
        </p>
    </div>

    <div class="dashboard-menu">

        <div class="menu-card">
            <h3>Kelola Coffee</h3>
            <p>Tambah, ubah, dan hapus menu coffee.</p>
            <a href="coffee/coffee.php">Masuk</a>
        </div>

        <div class="menu-card">
            <h3>Kelola Beverage</h3>
            <p>Kelola seluruh menu beverage.</p>
            <a href="beverage/beverage.php">Masuk</a>
        </div>

        <div class="menu-card">
            <h3>Kelola Pastry</h3>
            <p>Kelola seluruh menu pastry.</p>
            <a href="pastry/pastry.php">Masuk</a>
        </div>

        <div class="menu-card">
            <h3>Data Pesanan</h3>
            <p>Lihat dan kelola pesanan pelanggan.</p>
            <a href="admin/orders.php">Masuk</a>
        </div>

        <div class="menu-card">
            <h3>Laporan Keuangan</h3>
            <p>Lihat dan kelola pesanan pelanggan.</p>
            <a href="admin/laporan.php">Masuk</a>
        </div>

    </div>

</div>

</body>
</html>