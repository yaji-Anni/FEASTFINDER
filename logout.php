<?php
session_start();
session_unset(); // Removes all session variables
session_destroy(); // Destroys the session
header("Location: Login.php"); // Redirects back to login page
exit();
?>