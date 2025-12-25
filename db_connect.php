<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "elite_cars_db";
$port = 3307; // ده الرقم السحري اللي هيحل المشكلة عندك

// أمر الاتصال مع إضافة البورت
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// فحص الاتصال
if (!$conn) {
    // محاولة أخيرة لو البورت 3307 منفعلش
    $conn = mysqli_connect($servername, $username, $password, $dbname);
}

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>