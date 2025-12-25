<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - EliteCars</title>

    <style>
       
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #0f0f0f;
            color: #fff;
            overflow-x: hidden;
        }

        
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0,0,0,0.9);
            border-bottom: 1px solid #222;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: red;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            transition: 0.3s;
        }

        /* .nav-links a:hover,
        .nav-links .active {
            color: red;
        } */

        .rent-btn {
            background: red;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: bold;
        }

        .rent-btn:hover {
            background: darkred;
        }

    
        .about-hero {
            padding: 180px 80px 80px;
            text-align: center;
            background: linear-gradient(rgba(15, 15, 15, 0.8), #0f0f0f), 
                        url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=2070'); /* صورة خلفية اختيارية */
            background-size: cover;
            background-position: center;
        }

        .about-hero h1 {
            font-size: 50px;
            margin-bottom: 20px;
            color: #fff;
        }

        .about-hero p {
            font-size: 20px;
            color: #ccc;
            max-width: 800px;
            margin: auto;
            line-height: 1.6;
        }

      
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 60px 80px;
            background: #0f0f0f;
        }

        .feature-box {
            background: #161616;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #222;
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-10px);
            border-color: red;
            box-shadow: 0 10px 30px rgba(255, 0, 0, 0.1);
        }

        .feature-box h3 {
            color: red;
            margin-bottom: 15px;
            font-size: 22px;
        }

        /* قسم معلومات عنا */
        .who-we-are {
            padding: 80px;
            background: #111;
            display: flex;
            flex-wrap: wrap;
            gap: 50px;
            align-items: center;
        }

        .who-text {
            flex: 1;
            min-width: 300px;
        }

        .who-text h2 {
            color: red;
            font-size: 35px;
            margin-bottom: 25px;
        }

        .who-text p {
            line-height: 1.8;
            color: #ccc;
            margin-bottom: 20px;
            font-size: 17px;
        }

        .check-list {
            list-style: none;
        }

        .check-list li {
            margin-bottom: 12px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .check-list li::before {
            content: '✔';
            color: red;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 40px;
            background: #000;
            border-top: 1px solid #222;
            color: #666;
        }

       
        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .about-hero { padding: 140px 20px 60px; }
            .who-we-are { padding: 40px 20px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">EliteCars</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a class="active" href="carsPage.php">Cars</a></li>
        <li><a href="blog.php">Blog</a></li>
        <li><a href="bookingHistory.php" class="active">Booking</a></li>
        <li><a href="about.php">About</a></li>
        <li><a class="rent-btn-nav" href="rent.php">Rent Car</a></li>
    </ul>
</nav>


<section class="about-hero">
    <h1>About EliteCars</h1>
    <p>
        EliteCars provides premium car rental services with luxury,
        safety, and comfort for your perfect journey.
    </p>
</section>

<section class="features">
    <div class="feature-box">
        <h3>Luxury Cars</h3>
        <p>A collection of the world's most prestigious vehicles ready for you.</p>
    </div>
    <div class="feature-box">
        <h3>Best Prices</h3>
        <p>Luxury doesn't always mean expensive. We offer competitive rates.</p>
    </div>
    <div class="feature-box">
        <h3>24/7 Support</h3>
        <p>Our team is always there for you, anytime and anywhere.</p>
    </div>
</section>

<section class="who-we-are">
    <div class="who-text">
        <h2>Who We Are</h2>
        <p>
            EliteCars is a professional car rental company providing luxury and economy vehicles
            for personal and business needs. Our mission is to deliver high-quality cars at affordable
            prices with excellent customer service.
        </p>
        <p>
            We started with a passion for cars and a goal to make premium driving experiences 
            accessible to everyone who appreciates quality and performance.
        </p>
    </div>
    <div class="who-text">
        <h2 style="font-size: 28px;">Why Choose Us?</h2>
        <ul class="check-list">
            <li>Wide range of modern vehicles</li>
            <li>Affordable and transparent pricing plans</li>
            <li>24/7 customer and roadside support</li>
            <li>Safe, reliable, and fully insured service</li>
            <li>Fast and easy booking process</li>
        </ul>
    </div>
</section>

<footer>
    <p>© 2025 EliteCars. All rights reserved.</p>
</footer>

</body>
</html>