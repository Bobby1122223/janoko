<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-logo">
        Janoko & <span>Lineroastery.</span>
    </a>
</nav>

<section class="login-section">

<div class="login-container">

<h2><span>User</span> Register</h2>

<form action="proses-register.php" method="POST">

<div class="input-group">
<input type="text" name="nama" placeholder="Nama Lengkap" required>
</div>


<div class="input-group">
<input type="text" name="username" placeholder="Username" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" class="login-btn">
Daftar
</button>

</form>

</div>

</section>

</body>
</html>