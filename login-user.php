<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Janoko & Lineroastery</title>

  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <a href="index.php" class="navbar-logo">
      Janoko & <span>Lineroastery.</span>
    </a>

    <div class="navbar-nav">
      <a href="index.php">Home</a>
      <a href="menu.php">Menu</a>
      <a href="login-user.php">Login</a>
    </div>
  </nav>

  <!-- Login Section -->
  <section class="login-section">
    <div class="login-container">

      <h2><span>user</span> Login</h2>

     <form action="proses-login-user.php" method="POST">

  <div class="input-group">
    <i data-feather="user"></i>
    <input type="text" name="username" placeholder="Username" required>
  </div>

  <div class="input-group">
    <i data-feather="lock"></i>
    <input type="password" name="password" placeholder="Password" required>
  </div>

  <button type="submit" class="login-btn">
    Login
  </button>

</form>
<div class="register-link">
    Belum punya akun?
    <a href="register.php">Daftar Sekarang</a>
</div>
    </div>
  </section>

  <script>
    feather.replace();
  </script>
  <script src="https://unpkg.com/feather-icons"></script>

</body>
</html>