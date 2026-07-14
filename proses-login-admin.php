<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi,
"SELECT * FROM admin
WHERE username='$username'
AND password='$password'");

$data = mysqli_num_rows($query);

if($data > 0){

    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: dashboard.php");

}else{

    echo "
    <script>
    alert('Username atau Password Salah');
    window.location='login.php';
    </script>";
}
?>