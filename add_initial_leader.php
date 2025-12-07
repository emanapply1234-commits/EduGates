<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Check if a leader already exists
$sql = "SELECT id FROM users WHERE role = 'leader'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "A leader already exists. Use the leader's dashboard to add more users.";
    exit();
}

// Add the initial leader
$username = 'samir';
$password = '1234'; // Change this password after logging in
$hashed_password = hash_password($password);
$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', 'leader')";
if (mysqli_query($conn, $sql)) {
    echo "Initial leader created successfully! Username: $username, Password: $password";
} else {
    echo "Error creating initial leader: " . mysqli_error($conn);
}

mysqli_close($conn);
?>