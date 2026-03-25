<?php
// 1. Start session and buffering to prevent header errors
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Database Credentials
$host = "localhost";
$user = "root";
$pass = "00112"; // Your specific password
$dbname = "restaurant"; // Ensure your DB is named 'restaurant' or 'feast_finder'

// 3. Establish Connection
// We use @ to suppress the default PHP warning so our custom 'die' message looks cleaner
$conn = @mysqli_connect($host, $user, $pass, $dbname);

// 4. Error Handling
if (!$conn) {
    // If connection fails, show a styled error and stop the script
    die("<div style='color: white; background: #ff4757; padding: 20px; font-family: sans-serif; border-radius: 8px; text-align: center;'>
            <h2> Connection Failed</h2>
            <p>" . mysqli_connect_error() . "</p>
            <p>Check if XAMPP MySQL is running and your password is correct.</p>
         </div>");
}

// 5. Set Character Set to support special characters
mysqli_set_charset($conn, "utf8");

// Optional: You can uncomment the line below for testing, but remove it for the final project
// echo "<script>console.log('Database Connected Successfully');</script>";
?>