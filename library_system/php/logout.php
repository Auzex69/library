<?php
// ============================================
// logout.php - Admin Logout
// Destroys session and redirects to login page
// ============================================
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page
header("Location: ../index.php");
exit();
?>
