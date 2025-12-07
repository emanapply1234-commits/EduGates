<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Restrict access to leaders only
require_login('leader');

$user_id = $_SESSION['user_id'];

// Fetch all users except the current leader
$sql = "SELECT id, username, role, level FROM users WHERE id != '$user_id'";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Count current leaders to enforce the limit
$sql = "SELECT COUNT(*) as total_leaders FROM users WHERE role = 'leader'";
$result = mysqli_query($conn, $sql);
$total_leaders = mysqli_fetch_assoc($result)['total_leaders'];

// Add new user (team member or leader)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    // Validate input
    if (empty($username) || empty($password) || !in_array($role, ['team_member', 'leader'])) {
        $error = "Please fill all fields correctly.";
    } elseif ($role === 'leader' && $total_leaders >= 3) {
        $error = "Cannot add more leaders. The maximum limit of 3 leaders has been reached.";
    } else {
        // Check if username exists
        $sql = "SELECT id FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $error = "Username already exists.";
        } else {
            // Insert new user
            $hashed_password = hash_password($password);
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')";
            if (mysqli_query($conn, $sql)) {
                header('Location: manage_users.php');
                exit();
            } else {
                $error = "Failed to add user: " . mysqli_error($conn);
            }
        }
    }
}

// Delete user
if (isset($_GET['delete'])) {
    $delete_user_id = (int)$_GET['delete'];
    // Prevent deleting the current leader
    if ($delete_user_id !== $user_id) {
        $sql = "DELETE FROM users WHERE id = '$delete_user_id'";
        mysqli_query($conn, $sql);
        header('Location: manage_users.php');
        exit();
    }
}
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Users - EduGates</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
        <style>
            .user-list {
                margin: 20px 0;
            }
            .user {
                background: var(--white);
                padding: 15px;
                margin: 10px 0;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow);
                display: flex;
                justify-content: space-between;
                align-items: center;
                transition: var(--transition);
            }
            .user:hover {
                transform: translateY(-3px);
            }
            .user a.delete {
                color: #DC2626;
                font-weight: 500;
            }
            .user a.delete:hover {
                color: #B91C1C;
            }
        </style>
    </head>
    <body>


    <main>
        <div style="text-align: center;">
            <img src="images/mr_edu_idea.png" alt="Mr. Edu Idea" style="max-width: 150px;">
        </div>

        <h3>Add New User</h3>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <label>Username: <input type="text" name="username" required></label><br>
            <label>Password: <input type="password" name="password" required></label><br>
            <label>Role:
                <select name="role" required>
                    <option value="" disabled selected>Select role</option>
                    <option value="team_member">Team Member</option>
                    <option value="leader" <?php if ($total_leaders >= 3) echo 'disabled'; ?>>Leader</option>
                </select>
            </label><br>
            <?php if ($total_leaders >= 3): ?>
                <p style="color:red;">Maximum of 3 leaders reached.</p>
            <?php endif; ?>
            <button type="submit" name="add_user">Add User</button>
        </form>

        <h3>User List</h3>
        <div class="user-list">
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <div class="user">
                        <span>
                            <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                            (Role: <?php echo ucfirst($user['role']); ?>
                            <?php if ($user['role'] === 'student') echo ", Level: " . $user['level']; ?>)
                        </span>
                        <a href="manage_users.php?delete=<?php echo $user['id']; ?>"
                           class="delete"
                           onclick="return confirm('Are you sure you want to delete this user?');">
                            Delete
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center;">
                    <img src="images/mr_edu_thinking.png" alt="Mr. Edu Thinking" style="max-width: 150px;">
                    <p>No users found.</p>
                </div>
            <?php endif; ?>
        </div>
        <p style="text-align: center;"><a href="dashboard.php">Back to Dashboard</a></p>
    </main>

    <footer>
        <p>© 2025 EduGates. All rights reserved.</p>
        <p><a href="logout.php">Logout</a></p>
    </footer>
    </body>
    </html>
<?php mysqli_close($conn); ?>