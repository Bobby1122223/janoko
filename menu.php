<?php
session_start();
include 'config/koneksi.php';

$beverage = mysqli_query(
    $koneksi,
    "SELECT * FROM beverage"
);

$pastry = mysqli_query(
    $koneksi,
    "SELECT * FROM pastry"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Menu - Janoko & Line Roastery</title>

  <!-- CSS -->
  <link rel="stylesheet" href="css/style.css">

  <!-- Feather Icons -->
  <script src="https://unpkg.com/feather-icons"></script>
</head>

<body>

  <!-- Navbar Start -->
  <nav class="navbar">
    <a href="index.php" class="navbar-logo">
      Janoko & <span>Lineroastery.</span>
    </a>

    

    <div class="menu-header-mobile">
    <a href="index.php" class="home-btn">
        Home
    </a>
</div>
  </nav>
  <!-- Navbar End -->
   
 <div class="shopping-cart">

<?php

$total = 0;

if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $kategori => $produk){

foreach($produk as $id => $qty){

$id = (int)$id;

if($kategori=="coffee"){

    $sql="SELECT * FROM coffee WHERE id=$id";
    $folder="coffee";
    $namaField="nama_coffee";

}elseif($kategori=="beverage"){

    $sql="SELECT * FROM beverage WHERE id=$id";
    $folder="beverage";
    $namaField="nama_beverage";

}else{

    $sql="SELECT * FROM pastry WHERE id=$id";
    $folder="pastry";
    $namaField="nama_pastry";

}

$data=mysqli_query($koneksi,$sql);

$item=mysqli_fetch_assoc($data);

$total += $item['harga'] * $qty;

?>

<div class="cart-item">

<div class="cart-image">

<img src="img/<?php echo $folder; ?>/<?php echo $item['gambar']; ?>">

</div>

<div class="item-detail">

<h3><?php echo $item[$namaField]; ?></h3>

<small>
<?php echo ucfirst($kategori); ?>
</small>

<div class="item-price">

Rp <?php echo number_format($item['harga'],0,',','.'); ?>

</div>

<div class="qty-control">

<a href="shopping-cart/kurang-qty.php?id=<?php echo $id; ?>&kategori=<?php echo $kategori; ?>"
class="qty-btn">-</a>

<span class="qty-number">

<?php echo $qty; ?>

</span>

<a href="shopping-cart/tambah-qty.php?id=<?php echo $id; ?>&kategori=<?php echo $kategori; ?>"
class="qty-btn">+</a>

</div>

</div>

<a href="shopping-cart/hapus-cart.php?id=<?php echo $id; ?>&kategori=<?php echo $kategori; ?>"
class="remove-link">

<i data-feather="trash-2"></i>

</a>

</div>

<?php

}

}

}

?>

<div class="cart-total">

Total :
Rp <?php echo number_format($total,0,',','.'); ?>

</div>

<a href="checkout/checkout.php"
class="checkout-btn">

Checkout

</a>

</div>

  <!-- Beverage Section Start -->
<section class="coffee-menu">

  <h2><span>Coffee</span> Menu</h2>

  <div class="menu-container">
<?php while($row = mysqli_fetch_assoc($beverage)) { ?>
    <div class="menu-card">

    <div class="menu-icons">
        <a href="shopping-cart/add-cart.php?id=<?php echo $row['id']; ?>&kategori=beverage" class="cart-btn">
    <i data-feather="shopping-cart"></i>
</a>
    </div>

    <div class="menu-image">
        <img src="img/beverage/<?php echo $row['gambar']; ?>"
             alt="<?php echo $row['nama_beverage']; ?>">
    </div>

    <div class="menu-content">

        <h3>
            <?php echo $row['nama_beverage']; ?>
        </h3>

        <div class="menu-stars">
            ⭐⭐⭐⭐⭐
        </div>

        <p class="menu-desc">
            <?php echo $row['deskripsi']; ?>
        </p>

        <div class="menu-price">
            Rp <?php echo number_format($row['harga'],0,',','.'); ?>
        </div>

    </div>

    

</div>
<?php } ?>
  </div>
</section>
<!-- Pastry Section Start -->
<section class="coffee-menu">

    <h2><span>Pastry</span> Menu</h2>

    <div class="menu-container">

    <?php while($row = mysqli_fetch_assoc($pastry)) { ?>
        <div class="menu-card">

            <div class="menu-icons">
                <a href="shopping-cart/add-cart.php?id=<?php echo $row['id']; ?>&kategori=pastry" class="cart-btn">
    <i data-feather="shopping-cart"></i>
</a>
            </div>

            <div class="menu-image">
                <img src="img/pastry/<?php echo $row['gambar']; ?>"
                     alt="<?php echo $row['nama_pastry']; ?>">
            </div>

            <div class="menu-content">

                <h3>
                    <?php echo $row['nama_pastry']; ?>
                </h3>

                <div class="menu-stars">
                    ⭐⭐⭐⭐⭐
                </div>

                <p class="menu-desc">
                    <?php echo $row['deskripsi']; ?>
                </p>

                <div class="menu-price">
                    Rp <?php echo number_format($row['harga'],0,',','.'); ?>
                </div>

            </div>

        </div>
    <?php } ?>

    </div>
</section>
<!-- Pastry Section End -->
  </section>
  


  <!-- Feather Icons -->
  <script>
    feather.replace();
  </script>

</body>

</html> 