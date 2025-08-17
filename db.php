<?php
// db.php - Database Connection File

// --- Database Configuration ---
$servername = "localhost"; // Server name, usually "localhost" for XAMPP
$username = "root";      // Default username for XAMPP MySQL
$password = "";          // Default password for XAMPP MySQL is empty
$dbname = "expense_tracker_db"; // The database name we created

// --- Create Connection ---
$conn = new mysqli($servername, $username, $password, $dbname);

// --- Check Connection ---
if ($conn->connect_error) {
    // If connection fails, stop the script and show an error message
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to utf8mb4 to support Bangla characters properly
$conn->set_charset("utf8mb4");
?>
