<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Fleet - EliteCars</title>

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

      
        .page {
            padding: 140px 80px 60px;
        }

        .page h1 {
            text-align: center;
            font-size: 45px;
            margin-bottom: 50px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .cars-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 380px));
    gap: 30px;
    justify-content: center;
}


        .car-card {
            background: #161616;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid #222;
            display: flex;
            flex-direction: column;
        }

        .car-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(255,0,0,0.15);
            border-color: red;
        }

        .car-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid #222;
        }

        .car-info {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .car-info h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #fff;
            text-transform: capitalize;
        }

        .car-details {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .car-details span {
            background: #222;
            padding: 4px 10px;
            border-radius: 4px;
            color: #ccc;
        }

        .price-row {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #333;
        }

        .price-row .amount {
            color: red;
            font-weight: bold;
            font-size: 22px;
        }

       
        .btn {
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 20px;
            padding: 14px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
            border: none;
            font-size: 16px;
        }

        .btn:hover {
            background: darkred;
        }
        .filter-box {
    max-width: 500px;
    margin: 0 auto 50px;
}

.filter-box input {
    width: 100%;
    padding: 15px 18px;
    border-radius: 10px;
    border: 1px solid #333;
    font-size: 16px;
    background: #111;
    color: #fff;
    outline: none;
    transition: 0.3s;
}

.filter-box input::placeholder {
    color: #777;
}

.filter-box input:focus {
    border-color: red;
    box-shadow: 0 0 10px rgba(255, 0, 0, 0.4);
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
    <h1>Our Luxury Fleet</h1>

    <div class="filter-box">
    <input 
        type="text" 
        id="searchInput" 
        placeholder="Search by brand or model (BMW, BMW XM...)"
        onkeyup="filterCars()"
    >
</div>

    <div class="cars-grid">
        <div class="car-card" data-brand="bmw" data-type="suv" data-price="120">
            <img src="images/BMW-XM-min-1000x741.webp" alt="BMW XM">
            <div class="car-info">
                <h3>BMW XM</h3>
                <div class="car-details"><span>Auto</span> <span>SUV</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$120</div></div>
                <button onclick="bookNow('BMW XM', 120)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="mercedes" data-type="luxury" data-price="250">
            <img src="images/g63.jpg" alt="Mercedes G63">
            <div class="car-info">
                <h3>Mercedes G63</h3>
                <div class="car-details"><span>Auto</span> <span>Luxury</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$250</div></div>
                <button onclick="bookNow('Mercedes G63', 250)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="bentley" data-type="luxury" data-price="250">
            <img src="images/bently.jpg" alt="Bentley">
            <div class="car-info">
                <h3>Bentley Continental</h3>
                <div class="car-details"><span>Auto</span> <span>Luxury</span> <span>4 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$250</div></div>
                <button onclick="bookNow('Bentley Continental', 250)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="bmw" data-type="luxury" data-price="250">
            <img src="images/x7.webp" alt="BMW X7">
            <div class="car-info">
                <h3>BMW X7</h3>
                <div class="car-details"><span>Auto</span> <span>Luxury</span> <span>7 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$250</div></div>
                <button onclick="bookNow('BMW X7', 250)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="bmw" data-type="sedan" data-price="90">
            <img src="images/Bmw 8 series.jpg" alt="BMW 8 Series">
            <div class="car-info">
                <h3>BMW 8 Series</h3>
                <div class="car-details"><span>Auto</span> <span>Sedan</span> <span>4 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$90</div></div>
                <button onclick="bookNow('BMW 8 Series', 90)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="mercedes" data-type="sedan" data-price="100">
            <img src="images/mercedescclass.webp" alt="Mercedes C-Class">
            <div class="car-info">
                <h3>Mercedes C-Class</h3>
                <div class="car-details"><span>Auto</span> <span>Sedan</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$100</div></div>
                <button onclick="bookNow('Mercedes C-Class', 100)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="cupra" data-type="suv" data-price="90">
            <img src="images/cupra.webp" alt="Cupra Formentor">
            <div class="car-info">
                <h3>Cupra Formentor</h3>
                <div class="car-details"><span>Auto</span> <span>SUV</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$90</div></div>
                <button onclick="bookNow('Cupra Formentor', 90)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="audi" data-type="luxury" data-price="110">
            <img src="images/audir8.webp" alt="Audi R8">
            <div class="car-info">
                <h3>Audi R8</h3>
                <div class="car-details"><span>Auto</span> <span>Sport</span> <span>2 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$110</div></div>
                <button onclick="bookNow('Audi R8', 110)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="porsche" data-type="sport" data-price="180">
            <img src="images/porche.jpeg" alt="Porsche Panamera">
            <div class="car-info">
                <h3>Porsche Panamera</h3>
                <div class="car-details"><span>Auto</span> <span>Sport</span> <span>4 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$180</div></div>
                <button onclick="bookNow('Porsche Panamera', 180)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="landrover" data-type="suv" data-price="150">
            <img src="images/rangerover.webp" alt="Range Rover">
            <div class="car-info">
                <h3>Range Rover Vogue</h3>
                <div class="car-details"><span>Auto</span> <span>SUV</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$150</div></div>
                <button onclick="bookNow('Range Rover', 150)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="tesla" data-type="electric" data-price="140">
            <img src="images/TES.webp" alt="Tesla Model S">
            <div class="car-info">
                <h3>Tesla Model S</h3>
                <div class="car-details"><span>Auto</span> <span>Electric</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$140</div></div>
                <button onclick="bookNow('Tesla Model S', 140)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="lamborghini" data-type="sport" data-price="900">
            <img src="images/URUS.webp" alt="Lamborghini Urus">
            <div class="car-info">
                <h3>Lamborghini Urus</h3>
                <div class="car-details"><span>Auto</span> <span>Super SUV</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$900</div></div>
                <button onclick="bookNow('Lamborghini Urus', 900)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="ferrari" data-type="sport" data-price="1200">
            <img src="images/F900.jpg" alt="Ferrari SF90">
            <div class="car-info">
                <h3>Ferrari SF90</h3>
                <div class="car-details"><span>Auto</span> <span>Hypercar</span> <span>2 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$1200</div></div>
                <button onclick="bookNow('Ferrari SF90', 1200)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="rolls-royce" data-type="luxury" data-price="1500">
            <img src="images/ROLLSE.jpg" alt="Rolls-Royce Cullinan">
            <div class="car-info">
                <h3>Rolls-Royce Cullinan</h3>
                <div class="car-details"><span>Auto</span> <span>Ultra Luxury</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$1500</div></div>
                <button onclick="bookNow('Rolls-Royce Cullinan', 1500)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="mclaren" data-type="sport" data-price="850">
            <img src="images/MAC.jpg" alt="McLaren 720S">
            <div class="car-info">
                <h3>McLaren 720S</h3>
                <div class="car-details"><span>Auto</span> <span>Supercar</span> <span>2 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$850</div></div>
                <button onclick="bookNow('McLaren 720S', 850)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="aston-martin" data-type="sport" data-price="500">
            <img src="images/ASTON2.jpg" alt="Aston Martin DBX">
            <div class="car-info">
                <h3>Aston Martin DBX</h3>
                <div class="car-details"><span>Auto</span> <span>Luxury SUV</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$500</div></div>
                <button onclick="bookNow('Aston Martin DBX', 500)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="cadillac" data-type="suv" data-price="300">
            <img src="images/CAD.webp" alt="Cadillac Escalade">
            <div class="car-info">
                <h3>Cadillac Escalade</h3>
                <div class="car-details"><span>Auto</span> <span>Full SUV</span> <span>7 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$300</div></div>
                <button onclick="bookNow('Cadillac Escalade', 300)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="chevrolet" data-type="sport" data-price="200">
            <img src="images/C8.webp" alt="Corvette C8">
            <div class="car-info">
                <h3>Corvette C8</h3>
                <div class="car-details"><span>Auto</span> <span>Sport</span> <span>2 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$200</div></div>
                <button onclick="bookNow('Corvette C8', 200)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="ford" data-type="sport" data-price="150">
            <img src="images/MOST.jpg" alt="Mustang Dark Horse">
            <div class="car-info">
                <h3>Mustang Dark Horse</h3>
                <div class="car-details"><span>Manual</span> <span>Muscle</span> <span>4 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$150</div></div>
                <button onclick="bookNow('Mustang Dark Horse', 150)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="dodge" data-type="sport" data-price="180">
            <img src="images/DOD.jpg" alt="Dodge Hellcat">
            <div class="car-info">
                <h3>Dodge Hellcat</h3>
                <div class="car-details"><span>Auto</span> <span>Muscle</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$180</div></div>
                <button onclick="bookNow('Dodge Hellcat', 180)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="nissan" data-type="sport" data-price="400">
            <img src="images/NISSAN3.jpg" alt="Nissan GT-R">
            <div class="car-info">
                <h3>Nissan GT-R R35</h3>
                <div class="car-details"><span>Auto</span> <span>Supercar</span> <span>4 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$400</div></div>
                <button onclick="bookNow('Nissan GT-R', 400)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="audi" data-type="suv" data-price="190">
            <img src="images/RS.jpg" alt="Audi RSQ8">
            <div class="car-info">
                <h3>Audi RSQ8</h3>
                <div class="car-details"><span>Auto</span> <span>Sport SUV</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$190</div></div>
                <button onclick="bookNow('Audi RSQ8', 190)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="toyota" data-type="sport" data-price="140">
            <img src="images/SYUBRA.jpg" alt="Toyota Supra">
            <div class="car-info">
                <h3>Toyota Supra MK5</h3>
                <div class="car-details"><span>Auto</span> <span>Sport</span> <span>2 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$140</div></div>
                <button onclick="bookNow('Toyota Supra MK5', 140)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="landrover" data-type="suv" data-price="220">
            <img src="images/LAND.jpg" alt="Defender 110">
            <div class="car-info">
                <h3>Land Rover Defender</h3>
                <div class="car-details"><span>Auto</span> <span>Off-road</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$220</div></div>
                <button onclick="bookNow('Defender 110', 220)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="jeep" data-type="suv" data-price="130">
            <img src="images/JEEP.jpg" alt="Jeep Wrangler">
            <div class="car-info">
                <h3>Jeep Wrangler Rubicon</h3>
                <div class="car-details"><span>Auto</span> <span>Off-road</span> <span>4 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$130</div></div>
                <button onclick="bookNow('Jeep Wrangler', 130)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="mercedes" data-type="luxury" data-price="350">
            <img src="images/Mercedes-S-Class-plug-in-hybrid.jpg" alt="Mercedes S-Class">
            <div class="car-info">
                <h3>Mercedes S-Class 2024</h3>
                <div class="car-details"><span>Auto</span> <span>Executive</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$350</div></div>
                <button onclick="bookNow('Mercedes S-Class', 350)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="porsche" data-type="sport" data-price="450">
            <img src="images/PORCHE2.jpg" alt="Porsche 911 GT3">
            <div class="car-info">
                <h3>Porsche 911 GT3</h3>
                <div class="car-details"><span>PDK</span> <span>Track Car</span> <span>2 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$450</div></div>
                <button onclick="bookNow('Porsche 911 GT3', 450)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="lucid" data-type="electric" data-price="200">
            <img src="images/LUC.webp" alt="Lucid Air">
            <div class="car-info">
                <h3>Lucid Air Sapphire</h3>
                <div class="car-details"><span>Auto</span> <span>Electric</span> <span>5 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$200</div></div>
                <button onclick="bookNow('Lucid Air', 200)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="lexus" data-type="suv" data-price="280">
            <img src="images/lexus-lx-front-angle-low-view-149700.jpg" alt="Lexus LX600">
            <div class="car-info">
                <h3>Lexus LX600</h3>
                <div class="car-details"><span>Auto</span> <span>Luxury SUV</span> <span>7 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$280</div></div>
                <button onclick="bookNow('Lexus LX600', 280)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="bmw" data-type="sport" data-price="210">
            <img src="images/BMV.webp" alt="BMW M4">
            <div class="car-info">
                <h3>BMW M4 Competition</h3>
                <div class="car-details"><span>Auto</span> <span>Sport</span> <span>4 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$210</div></div>
                <button onclick="bookNow('BMW M4', 210)" class="btn">Rent Now</button>
            </div>
        </div>

        <div class="car-card" data-brand="bugatti" data-type="sport" data-price="5000">
            <img src="images/01 BUGATTI_Chiron-Profilee_auction.jpeg" alt="Bugatti Chiron">
            <div class="car-info">
                <h3>Bugatti Chiron</h3>
                <div class="car-details"><span>Auto</span> <span>Hypercar</span> <span>2 Seats</span></div>
                <div class="price-row"><p>Daily Rate</p><div class="amount">$5000</div></div>
                <button onclick="bookNow('Bugatti Chiron', 5000)" class="btn">Rent Now</button>
            </div>
        </div>
    </div>
</section>

<script>
    function bookNow(carName, price) {
       
        localStorage.setItem('selectedCarName', carName);
        localStorage.setItem('selectedCarPrice', price);
        window.location.href = 'rent.html';
    }
</script>

<script src="filter.js"></script>

</body>
</html>