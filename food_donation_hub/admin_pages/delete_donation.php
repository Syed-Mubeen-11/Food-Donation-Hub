<?php
session_start();
include '../sign_pages/db_connect.php';
if (!isset($_SESSION['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM donations WHERE id=$id");
}
header("Location: admin.php");
exit();
?>
