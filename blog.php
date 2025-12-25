<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog - EliteCars</title>

    <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background: #0f0f0f;
            color: #fff;
            line-height: 1.6;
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
            font-size: 15px;
            transition: 0.3s;
            text-transform: uppercase;
        }

        /* .nav-links a:hover,
        .nav-links .active {
            color: red;
        } */

        .rent-btn-nav {
            background: red;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: bold;
            color: #fff !important;
        }

        .rent-btn:hover {
            background: darkred;
        }

        .page {
            padding: 140px 80px;
        }

        .page h1 {
            text-align: center;
            font-size: 42px;
            margin-bottom: 40px;
        }

      
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .blog-card {
            background: #161616;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.4s;
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(255,0,0,0.3);
        }

        .blog-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .blog-content {
            padding: 20px;
        }

        .blog-content h3 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .blog-content p {
            font-size: 14px;
            color: #ccc;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .blog-content a {
            text-decoration: none;
            color: red;
            font-weight: bold;
        }

        .blog-content a:hover {
            text-decoration: underline;
        }

        .date {
            font-size: 12px;
            color: #888;
            margin-bottom: 8px;
            display: block;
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



<section class="page">
    <h1>Latest Articles</h1>

    <div class="blog-grid">

        <div class="blog-card">
            <img src="images/luxurycar.png">
            <div class="blog-content">
                <span class="date">Nov 25, 2025</span>
                <h3>Why Luxury Cars Are Worth Renting</h3>
                <p>
                    Luxury cars offer unmatched comfort, safety,
                    and an unforgettable driving experience.
                </p>
                <a href="https://havokjournal.com/cars/top-10-reasons-you-should-rent-a-luxury-car-for-special-occasions/?utm_source=chatgpt.com">Read More →</a>
            </div>
        </div>

        <div class="blog-card">
            <img src="images/road.webp">
            <div class="blog-content">
                <span class="date">Nov 18, 2025</span>
                <h3>Top 5 Cars for Long Road Trips</h3>
                <p>
                    Planning a long journey? Discover the best
                    cars that combine comfort and performance.
                </p>
                <a href="https://www.motortrend.com/features/best-cars-for-road-trips?utm_source=chatgpt.com">Read More →</a>
            </div>
        </div>

        <div class="blog-card">
            <img src="images/electric.webp">
            <div class="blog-content">
                <span class="date">Nov 10, 2025</span>
                <h3>Electric Cars: The Future of Driving</h3>
                <p>
                    Electric vehicles are transforming the auto
                    industry with eco-friendly solutions.
                </p>
                 <a href="https://techscribehub.medium.com/electric-cars-the-future-of-driving-or-a-costly-experiment-b47b2f8e9c89">Read More →</a>
            </div>
        </div>

        <div class="blog-card">
            <img src="images/choose.webp">
            <div class="blog-content">
                <span class="date">Nov 2, 2025</span>
                <h3>How to Choose the Right Rental Car</h3>
                <p>
                    Learn how to pick the perfect rental car
                    based on your needs and budget.
                </p>
                 <a href="https://thewhitegloveservice.com/how-to-choose-the-right-rental-car/?utm_source=chatgpt.com">Read More →</a>
            </div>
        </div>

    </div>
</section>

</body>
</html>
