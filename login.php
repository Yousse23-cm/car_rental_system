<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | EliteCars</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="auth.css">
</head>
<body>

<header>
  <div class="logo">EliteCars</div>
</header>

<section class="auth">
  <form class="auth-box" action="login_handler.php" method="POST">
    <h2>Login</h2>
    <p>Welcome back, please login to your account</p>

    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login_btn" class="btn">Login</button>

    <span class="switch">
      Don’t have an account? <a href="register.php">Register</a>
    </span>
  </form>
</section>

<div class="popup" id="popup">
  <div class="popup-box">
    <h3 id="popupTitle">Success</h3>
    <p id="popupMessage">Message here</p>
    <button id="popupBtn">OK</button>
  </div>
</div>

<script src="auth.js"></script>

</body>
</html>
