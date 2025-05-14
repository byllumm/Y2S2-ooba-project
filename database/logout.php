<?php
session_start();

session_unset();
session_destroy();

// Redirect the user to the homepage or wherever you want
header('Location: ../homepage/index.php');
exit();
?>