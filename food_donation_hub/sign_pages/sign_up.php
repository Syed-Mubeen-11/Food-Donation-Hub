<?php
include 'db_connect.php'; // connect to DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Check if username already exists
  $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
  if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('Username already exists!');</script>";
  } else {
    // Insert new user
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $sql)) {
      echo "<script>alert('Signup successful! You can now log in.'); window.location='sign_in.php';</script>";
    } else {
      echo "<script>alert('Error: Could not register user.');</script>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
  <link rel="stylesheet" href="sign_in.css">
</head>
<body>
  <div class="background">
    <div class="login-form">
      <h1>Sign Up</h1>
      <form method="POST">
        <input type="text" name="username" placeholder="Create Username" required><br>
        <input type="password" name="password" placeholder="Create Password" required><br>
        <button type="submit">Sign Up</button>
      </form>
      <p style="color:white; margin-top:10px;">Already have an account? <a href="sign_in.php" style="color:yellow;">Login here</a></p>
    </div>
  </div>
</body>
</html>
