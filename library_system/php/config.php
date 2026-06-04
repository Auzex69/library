<?php
// ============================================
// config.php - Database Connection File
// Edit DB_HOST, DB_USER, DB_PASS if needed
// ============================================

define('DB_HOST', 'localhost');   // Database host
define('DB_USER', 'root');        // MySQL username (default: root)
define('DB_PASS', '');            // MySQL password (default: empty on XAMPP)
define('DB_NAME', 'library_db'); // Database name

// Create connection using mysqli
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check if connection was successful
if (!$conn) {
    die("
        <div style='font-family:Arial;padding:30px;background:#fff0f0;border:2px solid red;margin:20px;border-radius:8px;'>
        <h2>❌ Database Connection Failed</h2>
        <p><strong>Error:</strong> " . mysqli_connect_error() . "</p>
        <p>Please check your database credentials in <code>php/config.php</code></p>
        <ul>
            <li>Make sure MySQL is running (XAMPP/WAMP)</li>
            <li>Verify DB_USER and DB_PASS are correct</li>
            <li>Import <code>database/library.sql</code> in phpMyAdmin</li>
        </ul>
        </div>
    ");
}

// Start session (so we can use $_SESSION across pages)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function: Check if admin is logged in
// Call this at the top of any protected page
function checkLogin() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: ../index.php");
        exit();
    }
}
?>
