<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | EliteCars</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="auth.css">
</head>
<body>

<header>
  <div class="logo">EliteCars</div>
</header>

<section class="auth">
<form class="auth-box" action="signup_handler.php" method="POST">
    <h2>Create Account</h2>
    <p>Join EliteCars today</p>

    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>

    <button type="submit" name="register_btn" class="btn">Register</button>

    <span class="switch">
      Already have an account? <a href="login.php">Login</a>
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
