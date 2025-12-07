<?php
require_once 'includes/db.php';

// Test the connection by running a simple query
$result = mysqli_query($conn, "SELECT 1");
if ($result) {
    echo "Database connection successful!";
} else {
    echo "Connection failed: " . mysqli_error($conn);
}

// Close the connection
mysqli_close($conn);
?>