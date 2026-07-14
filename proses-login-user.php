<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi,
"SELECT * FROM users
WHERE username='$username'
AND password='$password'");

$data = mysqli_num_rows($query);

if($data > 0){

    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: index.php");

}else{

    echo "
    <script>
    alert('Username atau Password Salah');
    window.location='login.php';
    </script>";
}
?>