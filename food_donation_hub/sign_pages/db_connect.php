<?php
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = "";     // no password by default
$dbname = "food_donation";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>
