<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: ../sign_pages/sign_in.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Food Donation Hub</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>

 <header>
  <h1>🍽️ Welcome to Food Donation Hub, <?php echo $_SESSION['username']; ?> 🍽️</h1>
  <a href="../sign_pages/logout.php" class="logout-btn">Logout</a>
</header>


  <section class="features">
    <div class="feature-card">
      <h3>👨‍🍳 Donors</h3>
      <p>Submit leftover food from events or restaurants.</p>
    </div>
    <div class="feature-card">
      <h3>🚗 Volunteers</h3>
      <p>Help by picking up and delivering donations.</p>
    </div>
    <div class="feature-card">
      <h3>🤝 Needy</h3>
      <p>Request food assistance in just a few clicks.</p>
    </div>
  </section>

  <main>
    <section class="mission">
      <h5>🚀 Our mission is to connect food donors with those in need, reducing food waste and fighting hunger in our communities. 🚀</h5>
    </section>

    <section class="nav-buttons">
      <a href="../donation_pages/donate.php">Donate Food</a>
      <a href="../request_pages/request.php">Request Food</a>
      <a href="../admin_pages/admin_login.php">Admin Panel</a>
      <a href="../final_pages/aboutus.html">About Us</a>
      <a href="../final_pages/contactus.html">Contact Us</a>
    </section>
  </main>

  <footer>
    &copy; 2025 Food Donation Hub. All rights reserved.
  </footer>

</body>
</html>
