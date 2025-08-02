<?php
session_start();      // Start the session (so you can clear it)
session_unset();      // Remove all session variables
session_destroy();    // Destroy the session itself
header("Location: login.php");  // Redirect user to login page
exit;                 // Stop further code execution
?>
