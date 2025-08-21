<?php
// Database connection details
$servername = "mysql.broadviewpublications.com"; // Your database host (usually 'localhost' for XAMPP)
$username = "broadview_db";        // Your database username (default for XAMPP is 'root')
$password = "cXrA827FG9oB";            // Your database password (default for XAMPP is empty, or leave blank)
$dbname = "broadviewpub";    // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If connection fails, stop script execution and show error
    die("Connection failed: " . $conn->connect_error);
}
// Optional: Set character set to utf8mb4 if not already set by default
$conn->set_charset("utf8mb4");
?>