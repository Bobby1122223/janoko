<?php
session_start();

$id = $_GET['id'];

if(isset($_SESSION['cart'][$id])){
    unset($_SESSION['cart'][$id]);
}

if(isset($_SESSION['cart']) && empty($_SESSION['cart'])){
    unset($_SESSION['cart']);
}

header("Location: ../index.php");
exit;
?>