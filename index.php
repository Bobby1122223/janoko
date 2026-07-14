<?php
session_start();
include 'config/koneksi.php';

$coffee = mysqli_query(
    $koneksi,
    "SELECT * FROM coffee"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jawakuno Kopi</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap"
    rel="stylesheet"> 

  <!-- Feather Icons -->
  <script src="https://unpkg.com/feather-icons"></script>

  <!-- My Style -->
  <link rel="stylesheet" href="css/style.css">

<!-- Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


</head>

<body>

  <!-- Navbar start -->
   <?php

$jumlah_cart = 0;

if(isset($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $qty){

        $jumlah_cart += $qty;

    }

}
?>
  <nav class="navbar">
    <a href="#" class="navbar-logo">Janoko & <span>Lineroastery.</span></a>

    <div class="navbar-nav">
      <a href="#home">Home</a>
      <a href="#about">Tentang Kami</a>
      <a href="menu.php">Menu</a>
      <a href="#products">Produk</a>
      <a href="customer/pesanan.php">Pesanan Saya</a>
    </div>
<div class="navbar-extra">
  <a href="checkout/checkout.php" id="shopping-cart-button" class="cart-icon">

    <i data-feather="shopping-cart"></i>

    <?php if($jumlah_cart > 0): ?>
        <span class="cart-badge">
            <?php echo $jumlah_cart; ?>
        </span>
    <?php endif; ?>

</a>
  <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
 
</div>


    <!-- Shopping Cart start -->
    <div class="shopping-cart">

<?php

$total = 0;

if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $id => $qty){

$id = (int)$id;

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM coffee WHERE id=$id"
);

$item = mysqli_fetch_assoc($data);

?>

<div class="cart-item">

    <div class="cart-image">
        <img src="img/coffee/<?php echo $item['gambar']; ?>"
             alt="<?php echo $item['nama_coffee']; ?>">
    </div>

    <div class="item-detail">

        <h3><?php echo $item['nama_coffee']; ?></h3>

        <div class="item-price">
            Rp <?php echo number_format($item['harga'],0,',','.'); ?>
        </div>

        <div class="qty-control">

            <a href="shopping-cart/kurang-qty.php?id=<?php echo $id; ?>"
               class="qty-btn">-</a>

            <span class="qty-number">
                <?php echo $qty; ?>
            </span>

            <a href="shopping-cart/tambah-qty.php?id=<?php echo $id; ?>"
               class="qty-btn">+</a>

        </div>

    </div>

    <a href="shopping-cart/hapus-cart.php?id=<?php echo $id; ?>"
       class="remove-link">
        <i data-feather="trash-2"></i>
    </a>

</div>

<?php

    $total += $item['harga'] * $qty;

}

}

?>

<div class="cart-total">
    Total :
    Rp <?php echo number_format($total,0,',','.'); ?>
</div>

<a href="checkout/checkout.php" class="checkout-btn">
    Checkout
</a>
    <!-- Shopping Cart end -->

 <!-- Navbar end -->
  </nav>

  <!-- Hero Section start -->
  <section class="hero" id="home">
    <div class="mask-container">
      <main class="content">
        <h1>Mari Nikmati Secangkir <span>Kopi</span></h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium, enim.</p>
      </main>
    </div>
  </section>
  <!-- Hero Section end -->

  <!-- About Section start -->
  <section id="about" class="about">
    <h2><span>Tentang</span> Kami</h2>

    <div class="row">
      <div class="about-img">
        <img src="img/tentang-kami.jpg" alt="Tentang Kami">
      </div>
      <div class="content">
        <h3>Kenapa memilih kopi kami?</h3>
        <p>Kami menyajikan kopi berkualitas yang dibuat dari biji kopi pilihan dengan proses pengolahan yang terjaga. Setiap sajian diracik dengan penuh perhatian untuk menghadirkan cita rasa yang khas, aroma yang harum, dan pengalaman menikmati kopi yang berkesan.</p>
        <p>Dengan suasana yang nyaman, pelayanan yang ramah, dan berbagai pilihan menu, Jawa Kuno Kopi menjadi tempat yang tepat untuk menikmati waktu bersama orang terdekat..</p>
      </div>
    </div>
  </section>
  <!-- About Section end -->

  <!-- Products Section start -->
  <section class="products" id="products">
    <h2><span>Produk Unggulan</span> Kami</h2>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo unde eum, ab fuga possimus iste.</p>
    <div class="row">

<?php while($row = mysqli_fetch_assoc($coffee)) { ?>

<div class="product-card">

    <div class="product-icons">
       <a href="shopping-cart/add-cart.php?id=<?php echo $row['id']; ?>">
    <i data-feather="shopping-cart"></i>
</a>
           <a href="#item-detail-modal-<?php echo $row['id']; ?>" class="item-detail-button">
        <i data-feather="eye"></i>
    </a>

    </div>

    <div class="product-image">
        <img src="img/coffee/<?php echo $row['gambar']; ?>"
             alt="<?php echo $row['nama_coffee']; ?>">
    </div>

    <div class="product-content">

        <h3>
            <?php echo $row['nama_coffee']; ?>
        </h3>

        <div class="product-stars">
            <i data-feather="star"></i>
            <i data-feather="star"></i>
            <i data-feather="star"></i>
            <i data-feather="star"></i>
            <i data-feather="star"></i>
        </div>

       <div class="product-price">
    Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
</div>

    </div>

</div>

<?php } ?>

</div>
  </section>
  <!-- Products Section end -->

  <!-- Footer start -->
  <footer>
    <div class="socials">
  <a href="https://www.instagram.com/warkop.janoko/" target="_blank">
    <i data-feather="instagram"></i>
  </a>
</div>

    <div class="links">
    <a href="index.html">Home</a>
    <a href="index.html#about">Tentang Kami</a>
    <a href="menu.php">Menu</a>
    </div>

    <div class="credit">
      <p>Created by <a href="">Muhammad Fadil</a>. | &copy; 2023.</p>
    </div>
  </footer>
  <!-- Footer end -->

  <!-- Modal Box Item Detail start -->

<?php
$coffee_modal = mysqli_query($koneksi, "SELECT * FROM coffee");
?>

<?php while($row = mysqli_fetch_assoc($coffee_modal)) { ?>

<div class="modal"
     id="item-detail-modal-<?php echo $row['id']; ?>">

    <div class="modal-container">

        <a href="#" class="close-icon">
            <i data-feather="x"></i>
        </a>

        <div class="modal-content">

            <img src="img/coffee/<?php echo $row['gambar']; ?>"
                 alt="<?php echo $row['nama_coffee']; ?>">

            <div class="product-content">

                <h3>
                    <?php echo $row['nama_coffee']; ?>
                </h3>

                <p>
                    <?php echo $row['deskripsi']; ?>
                </p>

                <div class="product-price">
                    Rp <?php echo number_format($row['harga'],0,',','.'); ?>
                </div>

            </div>

        </div>

    </div>

</div>

<?php } ?>

<!-- Modal Box Item Detail end -->

  <!-- Feather Icons -->
  <script>
    feather.replace()
  </script>

  <!-- My Javascript -->
  <script src="js/script.js"></script>
</body>

</html>