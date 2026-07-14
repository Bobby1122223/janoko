<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Janoko & Lineroastery</title>
  

  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <a href="index.html" class="navbar-logo">
      Janoko & <span>Lineroastery.</span>
    </a>
  </nav>

  <!-- Login Section -->
  <section class="login-section">
    <div class="login-container">

      <h2><span>Admin</span> Login</h2>

     <form action="proses-login-admin.php" method="POST">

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
    </div>
  </section>

  <script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace();
</script>

</body>
</html>