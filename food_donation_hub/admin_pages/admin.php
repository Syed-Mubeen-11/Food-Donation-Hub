<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}
include '../sign_pages/db_connect.php';

// Fetch donations
$donations = mysqli_query($conn, "SELECT * FROM donations ORDER BY id DESC");

// Fetch requests
$requests = mysqli_query($conn, "SELECT * FROM requests ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>

<h2>Admin Panel</h2>
<p>Logged in as: <?php echo $_SESSION['admin_username']; ?> | <a href="admin_logout.php">Logout</a></p>

<div class="toggle-buttons">
    <button onclick="showSection('requests')">View Requests</button>
    <button onclick="showSection('donations')">View Donations</button>
</div>

<!-- Requests Section -->
<div id="requestsSection" class="section">
    <h3>All Food Requests</h3>
    <?php if(mysqli_num_rows($requests) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($requests)): ?>
            <div class="request-card">
                <p><strong>Requester:</strong> <?= $row['requester_name'] ?></p>
                <p><strong>Location:</strong> <?= $row['location'] ?></p>
                <p><strong>People:</strong> <?= $row['people_count'] ?></p>
                <p><strong>Contact:</strong> <?= $row['contact_number'] ?></p>
                <a href="delete_request.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this request?')">Delete</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No food requests found.</p>
    <?php endif; ?>
</div>

<!-- Donations Section -->
<div id="donationsSection" class="section">
    <h3>Donation Listings</h3>
    <?php if(mysqli_num_rows($donations) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($donations)): ?>
            <div class="donation-card">
                <p><strong>Donor:</strong> <?= $row['donor_name'] ?></p>
                <p><strong>Food Type:</strong> <?= $row['food_type'] ?></p>
                <p><strong>Quantity:</strong> <?= $row['quantity'] ?></p>
                <p><strong>Pickup Location:</strong> <?= $row['pickup_location'] ?></p>
                <p><strong>Contact:</strong> <?= $row['contact_number'] ?></p>
                <a href="delete_donation.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this donation?')">Delete</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No donations found.</p>
    <?php endif; ?>
</div>

<script>
function showSection(section) {
    document.getElementById('requestsSection').style.display = section === 'requests' ? 'block' : 'none';
    document.getElementById('donationsSection').style.display = section === 'donations' ? 'block' : 'none';
}
// default section
showSection('requests');
</script>

</body>
</html>
