<?php
$servername = "YOUR_SERVER_NAME";  // e.g., localhost
$username = "YOUR_DB_USERNAME";    // e.g., root
$password = "YOUR_DB_PASSWORD";    // e.g., leave blank for local
$dbname = "YOUR_DATABASE_NAME";    // e.g., coffee_shop

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
