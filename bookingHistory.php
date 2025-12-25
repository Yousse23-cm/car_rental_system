<?php include 'db_connect.php'; ?>
<title>car</title>
     <link rel="stylesheet" href="book history.css">
     <link rel="stylesheet" href="style.css">
</head>
<body>
   <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking History</title>
    

<section class="page-header">
    <h1>Booking History</h1>
    <div class="line"></div>
</section>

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


<section class="history-container">

   
    <div class="history-card">
        <h3 class="car-name">Car Name</h3>
        <div class="info">
            <p><span>Booking ID:</span></p>
            <p><span>Start Date:</span></p>
            <p><span>End Date:</span></p>
            <p><span>Total Price:</span></p>
            <p class="status">Completed</p>
        </div>

        <div class="actions">
            <button>View</button>
            <button>Cancel</button>
        </div>
    </div>
    <div class="history-card">
    <h3 class="car-name">Car Name</h3>

    <div class="info">
        <p><span>Booking ID:</span></p>
        <p><span>Start Date:</span></p>
        <p><span>End Date:</span></p>
        <p><span>Total Price:</span></p>
        <p class="status">Completed</p>
    </div>

    <div class="actions">
        <button>View</button>
        <button>Cancel</button>
    </div>
</div>
<div class="history-card">
    <h3 class="car-name">Car Name</h3>

    <div class="info">
        <p><span>Booking ID:</span></p>
        <p><span>Start Date:</span></p>
        <p><span>End Date:</span></p>
        <p><span>Total Price:</span></p>
        <p class="status">Completed</p>
    </div>

    <div class="actions">
        <button>View</button>
        <button>Cancel</button>
    </div>
</div>
<div class="history-card">
    <h3 class="car-name">Car Name</h3>

    <div class="info">
        <p><span>Booking ID:</span></p>
        <p><span>Start Date:</span></p>
        <p><span>End Date:</span></p>
        <p><span>Total Price:</span></p>
        <p class="status">Completed</p>
    </div>

    <div class="actions">
        <button>View</button>
        <button>Cancel</button>
    </div>
</div>


</section>

<script>
const bookings = [
  {
    carName: "Car Name",
    bookingId: "",
    startDate: "",
    endDate: "",
    totalPrice: "",
    status: "Completed"
  },
  {
    carName: "Car Name",
    bookingId: "",
    startDate: "",
    endDate: "",
    totalPrice: "",
    status: "Completed"
  },
  {
    carName: "Car Name",
    bookingId: "",
    startDate: "",
    endDate: "",
    totalPrice: "",
    status: "Completed"
  },
  {
    carName: "Car Name",
    bookingId: "",
    startDate: "",
    endDate: "",
    totalPrice: "",
    status: "Completed"
  }
];

const container = document.querySelector(".history-container");
container.innerHTML = "";

bookings.forEach(b => {
  container.innerHTML += `
    <div class="history-card">
        <h3 class="car-name">${b.carName}</h3>

        <div class="info">
            <p><span>Booking ID:</span> ${b.bookingId}</p>
            <p><span>Start Date:</span> ${b.startDate}</p>
            <p><span>End Date:</span> ${b.endDate}</p>
            <p><span>Total Price:</span> ${b.totalPrice}</p>
            <p class="status">${b.status}</p>
        </div>

        <div class="actions">
            <button>View</button>
            <button>Cancel</button>
        </div>
    </div>
  `;
});
</script>



</body>
</html>