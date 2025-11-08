<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: ../sign_pages/sign_in.php");
  exit();
}

include '../sign_pages/db_connect.php'; // connect to DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $location = $_POST['location'];
  $people = $_POST['people'];
  $contact = $_POST['contact'];

  // Insert request into DB
  $sql = "INSERT INTO requests (requester_name, location, people_count, contact_number)
          VALUES ('$name', '$location', '$people', '$contact')";

  if (mysqli_query($conn, $sql)) {
    echo "<script>alert('✅ Your food request has been submitted successfully!');</script>";
  } else {
    echo "<script>alert('❌ Failed to submit request. Please try again.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <title>Request Food</title>
  <link rel='stylesheet' href='request.css'>
</head>
<body>

<form method='POST' autocomplete='off'>
  <h1>🍽️ Request Food</h1>
  <input type='text' name='name' placeholder='👤 Your Name' required>
  <input type='text' name='location' placeholder='📍 Location' required>
  <input type='number' name='people' placeholder='👨🏻‍👩🏻‍👧🏻‍👦🏻 Number of People' required>
  <input type='tel' name='contact' placeholder='📞 10-digit Contact' required>
  <button type='submit'>Submit</button>
</form>

</body>
</html>
