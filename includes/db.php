<?php
$host = 'localhost';
$dbname = 'edugates_db';
$username = 'root'; // Default XAMPP username (change if different)
$password = '';     // Default XAMPP password (change if different)

// Create a connection using mysqli
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>