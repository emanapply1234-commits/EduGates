<?php
// ==========================
// EduGates Database Setup
// ==========================

// 1. Database connection
$host = 'localhost';
$username = 'root';
$password = '';
$db_name = 'edugates_db';

$conn = mysqli_connect($host, $username, $password);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Create database if not exists
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $db_name";
if (mysqli_query($conn, $sql_create_db)) {
    echo "✅ Database '$db_name' ready.<br>";
} else {
    die("❌ Error creating database: " . mysqli_error($conn));
}

// 3. Select the database
mysqli_select_db($conn, $db_name);

// 4. Create 'users' table
$sql_create_users = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'team_member', 'leader') NOT NULL,
    level ENUM('1', '2', '3', '4') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql_create_users)) {
    echo "✅ Table 'users' ready.<br>";
} else {
    echo "❌ Error creating 'users' table: " . mysqli_error($conn) . "<br>";
}

// 5. Create 'resources' table
$sql_create_resources = "
CREATE TABLE IF NOT EXISTS resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    topic_name VARCHAR(100) NOT NULL,
    link VARCHAR(255) NOT NULL,
    level ENUM('1', '2', '3', '4') NOT NULL,
    added_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE CASCADE
)";
if (mysqli_query($conn, $sql_create_resources)) {
    echo "✅ Table 'resources' ready.<br>";
} else {
    echo "❌ Error creating 'resources' table: " . mysqli_error($conn) . "<br>";
}

// 6. Alter table utility function
function column_exists($conn, $table, $column) {
    $result = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE '$column'");
    return mysqli_num_rows($result) > 0;
}

// 7. Alter queries for 'resources'
$alter_queries = [];

if (column_exists($conn, 'resources', 'file_path')) {
    $alter_queries[] = "ALTER TABLE resources DROP COLUMN file_path";
}
if (!column_exists($conn, 'resources', 'file_path_1')) {
    $alter_queries[] = "ALTER TABLE resources ADD COLUMN file_path_1 VARCHAR(255) NOT NULL";
}
if (!column_exists($conn, 'resources', 'url_1')) {
    $alter_queries[] = "ALTER TABLE resources ADD COLUMN url_1 VARCHAR(255) DEFAULT NULL";
}
if (!column_exists($conn, 'resources', 'file_path_2')) {
    $alter_queries[] = "ALTER TABLE resources ADD COLUMN file_path_2 VARCHAR(255) DEFAULT NULL";
}
if (!column_exists($conn, 'resources', 'url_2')) {
    $alter_queries[] = "ALTER TABLE resources ADD COLUMN url_2 VARCHAR(255) DEFAULT NULL";
}

// 8. Execute alter queries
foreach ($alter_queries as $query) {
    if (mysqli_query($conn, $query)) {
        echo "🔄 Executed: $query<br>";
    } else {
        echo "❌ Error: $query - " . mysqli_error($conn) . "<br>";
    }
}

// 9. Modify file_path_1 to allow NULL
$modify_query = "ALTER TABLE resources MODIFY COLUMN file_path_1 VARCHAR(255) DEFAULT NULL";
if (mysqli_query($conn, $modify_query)) {
    echo "✅ file_path_1 modified to allow NULL.<br>";
} else {
    echo "❌ Error modifying file_path_1: " . mysqli_error($conn) . "<br>";
}

// 10. Done
mysqli_close($conn);
echo "<br> Database setup and schema updates complete!";
?>
