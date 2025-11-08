<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: ../sign_pages/sign_in.php");
  exit();
}

include '../sign_pages/db_connect.php'; // DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $food_type = $_POST['foodType'];
  $quantity = $_POST['quantity'];
  $pickup_location = $_POST['pickupLocation'];
  $contact_number = $_POST['contactNumber'];
  $donor_name = $_SESSION['username']; // logged-in user

  $sql = "INSERT INTO donations (donor_name, food_type, quantity, pickup_location, contact_number)
          VALUES ('$donor_name', '$food_type', '$quantity', '$pickup_location', '$contact_number')";

  if (mysqli_query($conn, $sql)) {
    // Trigger video popup after successful donation
    echo "<script>
      document.addEventListener('DOMContentLoaded', function() {
        const videoPopup = document.getElementById('videoPopup');
        const thankYouVideo = document.getElementById('thankYouVideo');
        videoPopup.style.display = 'flex';
        thankYouVideo.currentTime = 0;
        thankYouVideo.play();
      });
    </script>";
  } else {
    echo "<script>alert('Error saving your donation.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Donate Food</title>
  <link rel="stylesheet" href="donate.css">
</head>
<body>

  <div class="container">
    <h2>Donate Food</h2>

    <form id="donateForm" method="POST" autocomplete="off">
      <label for="foodType">Food Type:</label>
      <input type="text" id="foodType" name="foodType" placeholder="e.g., Fruits, Rice, Canned Goods" required>

      <label for="quantity">Quantity:</label>
      <input type="text" id="quantity" name="quantity" placeholder="e.g., 10 kg or 5 boxes" required>

      <label for="pickupLocation">Pickup Location:</label>
      <textarea id="pickupLocation" name="pickupLocation" placeholder="Enter the full address" required></textarea>

      <label for="contactNumber">Contact Number:</label>
      <input type="text" id="contactNumber" name="contactNumber" placeholder="10-digit mobile number" required>

      <button type="submit">Donate</button>
    </form>
  </div>

  <!-- Video Popup -->
  <div id="videoPopup">
    <div class="video-box">
      <video id="thankYouVideo" width="300" autoplay muted loop>
        <source src="../images/gif.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
      <button id="closeVideoBtn">OK</button>
    </div>
  </div>

  <script>
  const form = document.getElementById('donateForm');
  const videoPopup = document.getElementById('videoPopup');
  const closeVideoBtn = document.getElementById('closeVideoBtn');
  const thankYouVideo = document.getElementById('thankYouVideo');

  form.addEventListener('submit', function(e) {
    // Allow PHP to handle DB insert — so no e.preventDefault()
    // The PHP script will trigger popup display automatically.
  });

  closeVideoBtn.addEventListener('click', function() {
    videoPopup.style.display = 'none';
    thankYouVideo.pause();
  });
  </script>

</body>
</html>
