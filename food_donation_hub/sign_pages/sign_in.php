<?php
include 'db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) == 1) {
    $_SESSION['username'] = $username;
    echo "<script>alert('Login Successful'); window.location='../main_pages/index.php';</script>";
  } else {
    echo "<script>alert('Invalid username or password');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login Page</title>
  <link rel="stylesheet" href="sign_in.css" />
</head>
<body>
  <div class="background">
    <div class="login-form">
      <h1>Login</h1>
      <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
      </form>
      <p style="color:white; margin-top:10px;">Don't have an account? <a href="sign_up.php" style="color:yellow;">Sign up here</a></p>
    </div>
  </div>
</body>
</html>
