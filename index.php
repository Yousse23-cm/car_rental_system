<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Elite Cars</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
    body{background:#000;color:#fff}

   
    header{position:absolute;top:0;left:0;width:100%;padding:20px 60px;display:flex;justify-content:space-between;align-items:center;z-index:10}
    .logo{font-size:24px;font-weight:600;color:#e50914}
    nav a{margin:0 12px;color:#fff;text-decoration:none;font-size:14px}
    .btn{background:#e50914;padding:8px 14px; margin-top: 4px;color:#fff;text-decoration:none}

    
    .hero{height:100vh;background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),url('https://images.unsplash.com/photo-1503376780353-7e6692767b70') center/cover no-repeat;display:flex;align-items:center;justify-content:center;text-align:center}
    .hero h1{font-size:48px;font-weight:600}
    .hero p{margin:15px 0;font-size:14px;color:#ddd}
    .hero .btn{margin-top:15px;display:inline-block}
    .footer{
  background:#0b0b0b;
  padding:60px 0 20px;
  margin-top:80px;
}

.footer-container{
  width:90%;
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:40px;
}

.footer-box h3{
  color:#e50914;
  margin-bottom:15px;
  font-size:18px;
}

.footer-box p,
.footer-box a{
  font-size:14px;
  color:#ccc;
  line-height:1.8;
  text-decoration:none;
  display:block;
}

.footer-box a:hover{
  color:#e50914;
}

.footer-bottom{
  text-align:center;
  margin-top:40px;
  font-size:13px;
  color:#777;
  border-top:1px solid #222;
  padding-top:15px;
}


    /* Search
    .search-box{background:#111;padding:30px;display:flex;gap:15px;justify-content:center;align-items:center}
    .search-box select,.search-box button{padding:12px 15px;border:none;border-radius:4px}
    .search-box select{width:180px}
    .search-box button{background:#e50914;color:#fff;cursor:pointer} */
  </style>
</head>
<body>

<header>
  <div class="logo">EliteCars</div>
  <nav>
    <a href="index.php">HOME</a>
    <a href="carsPage.php">CARS</a>
    <a href="blog.php">BLOG</a>
    <li><a href="bookingHistory.php" class="active">BOOKING</a></li>
    <a href="about.php">ABOUT</a>
    <a href="carsPage.php" class="btn">Browse Cars</a>

  </nav>
</header>
 

<section class="hero">
  <div>
    <h1>Best Cars For The Best Journey</h1>
    <p>We provide best cars with the best prices. Enjoy your journey with safety and comfort.</p>
    <a href="about.html" class="btn">Learn More</a>
  </div>
</section>
<footer class="footer">
  <div class="footer-container">

    <div class="footer-box">
      <h3>EliteCars</h3>
      <p>Premium car rentals with comfort, safety, and style for every journey.</p>
    </div>

    <div class="footer-box">
      <h3>Contact Us</h3>
      <p>Email: support@elitecars.com</p>
      <p>Phone:+971 50 123 4567</p>
      <p>Location: DUBAI, United Arab Emirates</p>
    </div>

   
  </div>

  <div class="footer-bottom">
    © 2025 EliteCars. All Rights Reserved.
  </div>
</footer>

</body>
</html>
