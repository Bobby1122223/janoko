<?php

include 'config/koneksi.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi,
"INSERT INTO users
(nama,username,password)
VALUES
('$nama','$username','$password')");

if($query){

echo "
<script>
alert('Registrasi Berhasil');
window.location='login-user.php';
</script>";

}else{

echo "
<script>
alert('Registrasi Gagal');
window.location='register.php';
</script>";

}
?>