<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $level = $_POST['level'];

    // Validate input
    if (empty($username) || empty($password)) {
        $error = "Please fill all fields correctly.";
    } elseif (!in_array($level, ['1', '2', '3', '4'])) {
        $error = "Please select a valid level.";
    } else {
        // Check if username exists
        $sql = "SELECT id FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $error = "Username already exists.";
        } else {
            // Insert new student
            $hashed_password = hash_password($password);
            $sql = "INSERT INTO users (username, password, role, level) VALUES ('$username', '$hashed_password', 'student', '$level')";
            if (mysqli_query($conn, $sql)) {
                header('Location: login.php');
                exit();
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register - EduGates</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>


    <div style="text-align: center;">
        <img src="images/mr_edu_hello.png" alt="Mr. Edu Welcoming" style="max-width: 150px;">
    </div>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Username: <input type="text" name="username" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <label>Level:
            <select name="level" required>
                <option value="" disabled selected>Select your level</option>
                <option value="1">Level 1</option>
                <option value="2">Level 2</option>
                <option value="3">Level 3</option>
                <option value="4">Level 4</option>
            </select>
        </label><br>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
    </body>
    </html>
<?php mysqli_close($conn); ?>