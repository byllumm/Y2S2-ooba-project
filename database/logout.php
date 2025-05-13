<?php
session_start();

// Destroy all session variables
session_unset();

// Destroy the session itself
session_destroy();

// Redirect the user to the homepage or wherever you want
header("Location: index.php");
exit();
?>