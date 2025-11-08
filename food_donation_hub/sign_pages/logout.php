<?php
session_start();
session_destroy();
header("Location: ../sign_pages/sign_in.php");
exit();
?>
