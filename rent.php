<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rent Car | EliteCars</title>
  <link rel="stylesheet" href="rent.css">
</head>
<body>

<nav class="navbar">
  <div class="logo">EliteCars</div>
</nav>

<section class="rent-container">

  <div class="car-card">
    <h2>Selected Car</h2>
    <p id="carName">Choose a car</p>
    <p class="price">$<span id="pricePerDay">0</span> / day</p>
  </div>

  
  <form id="rentForm" class="rent-form">

    <h2>Customer Information</h2>
    <input type="text" placeholder="Full Name" required>
    <input type="tel" placeholder="Phone Number" required>
    <input type="email" placeholder="Email Address" required>
    <input type="date" placeholder="Date of Birth" required>

    <h2>Driving License</h2>
    <input type="text" placeholder="License Number" required>
    <input type="date" placeholder="License Expiry Date" required>

    <h2>Car Selection</h2>
    <select id="carSelect" required>
      <option value="">Select Car</option>
      <option value="120">BMW XM</option>
      <option value="250">Mercedes G63</option>
      <option value="150">Range Rover</option>
      <option value="180">Audi R8</option>
      <option value="140">BMW X7</option>
      <option value="90">BMW 8 Series</option>
      <option value="100">Mercedes C-Class</option>
      <option value="90">Cupra Formentor</option>
      <option value="180">Porsche Panamera</option>
      <option value="900">Lamborghini Urus</option>
      <option value="1200">Ferrari SF90</option>
      <option value="1500">Rolls-Royce Cullinan</option>
      <option value="850">McLaren 720S</option>
      <option value="500">Aston Martin DBX</option>
      <option value="300">Cadillac Escalade</option>
      <option value="200">Corvette C8</option>
      <option value="150">Mustang Dark Horse</option>
      <option value="180">Dodge Hellcat</option>
      <option value="140">Toyota Supra GT-R</option>
      <option value="190">Audi RSQ8</option>
      <option value="130">Jeep Wrangler</option>
      <option value="120">Defender 110</option>
      <option value="350">Mercedes S-Class</option>
      <option value="450">Porsche 911 GT3</option>
      <option value="200">Lucid Air</option>
      <option value="210">BMW M4</option>
      <option value="280">Lexus LX600</option>
      <option value="5000">Bugatti Chiron</option>
     
    </select>

    <h2>Pickup & Return</h2>
    <div class="grid">
      <div>
        <label>Pickup Date</label>
        <input type="date" id="pickupDate" required>
      </div>
      <div>
        <label>Return Date</label>
        <input type="date" id="returnDate" required>
      </div>
    </div>

    <h2>Extras</h2>
    <label><input type="checkbox" class="extra" value="20"> Full Insurance ($20/day)</label>
    <label><input type="checkbox" class="extra" value="15"> Additional Driver ($15/day)</label>
    <label><input type="checkbox" class="extra" value="10"> GPS System ($10/day)</label>

    <div class="summary">
      <p>Days: <span id="days">0</span></p>
      <p>Extras: $<span id="extrasPrice">0</span></p>
      <h3>Total: $<span id="totalPrice">0</span></h3>
      <small>⚠ Refundable Deposit: $1000</small>
    </div>

    <label class="terms">
      <input type="checkbox" required>
      I agree to Terms & Conditions
    </label>

    <button type="submit">Confirm Reservation</button>
    <p id="successMsg"></p>

  </form>

</section>

<script src="rent.js"></script>
</body>
</html>
