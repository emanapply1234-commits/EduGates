<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Restrict access to logged-in users
require_login();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch the user's level if they are a student
if ($role === 'student') {
    $sql = "SELECT level FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);
    $user_level = $user['level'];
}

// Handle resource search for students
$resources = [];
if ($role === 'student' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $search_term = trim($_POST['search_term']);
    $sql = "SELECT r.*, u.username AS added_by_name 
            FROM resources r 
            JOIN users u ON r.added_by = u.id 
            WHERE r.topic_name LIKE '%$search_term%' AND r.level = '$user_level'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $resources = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}

// Handle resource deletion for team members
if ($role === 'team_member' && isset($_GET['delete_resource'])) {
    $resource_id = (int)$_GET['delete_resource'];
    // Fetch the resource to get the file paths
    $sql = "SELECT file_path_1, file_path_2 FROM resources WHERE id = '$resource_id' AND added_by = '$user_id'";
    $result = mysqli_query($conn, $sql);
    $resource = mysqli_fetch_assoc($result);

    if ($resource) {
        // Delete the files from the server
        if ($resource['file_path_1'] && file_exists($resource['file_path_1'])) {
            unlink($resource['file_path_1']);
        }
        if ($resource['file_path_2'] && file_exists($resource['file_path_2'])) {
            unlink($resource['file_path_2']);
        }
        // Delete the resource from the database
        $sql = "DELETE FROM resources WHERE id = '$resource_id' AND added_by = '$user_id'";
        mysqli_query($conn, $sql);
    }
    header('Location: dashboard.php');
    exit();
}

// Stats for team members and leaders
$total_resources_by_user = 0;
if ($role === 'team_member') {
    $sql = "SELECT COUNT(*) as total FROM resources WHERE added_by = '$user_id'";
    $result = mysqli_query($conn, $sql);
    $total_resources_by_user = mysqli_fetch_assoc($result)['total'];
}

$total_users = 0;
$total_resources = 0;
$total_students = 0;
$total_team_members = 0;
$total_leaders = 0;
if ($role === 'leader') {
    $sql = "SELECT COUNT(*) as total FROM users";
    $result = mysqli_query($conn, $sql);
    $total_users = mysqli_fetch_assoc($result)['total'];

    $sql = "SELECT COUNT(*) as total FROM resources";
    $result = mysqli_query($conn, $sql);
    $total_resources = mysqli_fetch_assoc($result)['total'];

    $sql = "SELECT COUNT(*) as total FROM users WHERE role = 'student'";
    $result = mysqli_query($conn, $sql);
    $total_students = mysqli_fetch_assoc($result)['total'];

    $sql = "SELECT COUNT(*) as total FROM users WHERE role = 'team_member'";
    $result = mysqli_query($conn, $sql);
    $total_team_members = mysqli_fetch_assoc($result)['total'];

    $sql = "SELECT COUNT(*) as total FROM users WHERE role = 'leader'";
    $result = mysqli_query($conn, $sql);
    $total_leaders = mysqli_fetch_assoc($result)['total'];
}
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - EduGates</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
        <style>
            .resource-files {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }
            .admin-actions {
                display: flex;
                gap: 15px;
                justify-content: center;
                flex-wrap: wrap;
            }
        </style>
    </head>
    <body>


    <img src="images/banner.png" alt="EduGates Banner" class="banner">

    <main>
        <?php if ($role === 'student'): ?>
            <div class="welcome-section">
                <img src="images/mr_edu_hello.png" alt="Mr. Edu Welcoming" style="max-width: 150px;">
                <p>Hello, Level <?php echo $user_level; ?> Student! Ready to learn something new today?</p>
                <p><strong>Tip of the Day:</strong> "Stay curious – every question you ask is a step toward knowledge!"</p>
            </div>

            <h3>Search Educational Resources</h3>
            <form method="POST">
                <label>Search Topic: <input type="text" name="search_term" required></label>
                <button type="submit" name="search">Search</button>
            </form>
            <?php if (!empty($resources)): ?>
                <h4>Results:</h4>
                <?php foreach ($resources as $resource): ?>
                    <div class="resource">
                        <div>
                            <strong><?php echo htmlspecialchars($resource['topic_name']); ?></strong><br>
                            <div class="resource-files">
                                <?php if ($resource['file_path_1']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['file_path_1']); ?>" download>Download Resource 1</a>
                                <?php elseif ($resource['url_1']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['url_1']); ?>" target="_blank">Access Resource 1</a>
                                <?php endif; ?>
                                <?php if ($resource['file_path_2']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['file_path_2']); ?>" download>Download Resource 2</a>
                                <?php elseif ($resource['url_2']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['url_2']); ?>" target="_blank">Access Resource 2</a>
                                <?php endif; ?>
                            </div>
                            <small>Added by: <?php echo htmlspecialchars($resource['added_by_name']); ?> on <?php echo $resource['created_at']; ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php elseif (isset($_POST['search'])): ?>
                <div style="text-align: center;">
                    <img src="images/mr_edu_sign.png" alt="Mr. Edu Sign" style="max-width: 150px;">
                    <p>No resources found for your level (Level <?php echo $user_level; ?>).</p>
                </div>
            <?php endif; ?>

        <?php elseif ($role === 'team_member'): ?>
            <div class="welcome-section">
                <img src="images/mr_edu_thumbsup.png" alt="Mr. Edu Thumbs Up" style="max-width: 150px;">
                <p>Welcome, Team Member! Keep adding valuable resources for our students.</p>
            </div>

            <div class="stats-section">
                <div class="stat-card">
                    <h4>Total Resources Added</h4>
                    <p><?php echo $total_resources_by_user; ?></p>
                </div>
            </div>

            <h3>Manage Resources</h3>
            <p><a href="add_resource.php" class="admin-action add">Add New Resource</a></p>
            <?php
            $sql = "SELECT r.*, u.username AS added_by_name 
                    FROM resources r 
                    JOIN users u ON r.added_by = u.id 
                    WHERE r.added_by = '$user_id'";
            $result = mysqli_query($conn, $sql);
            $resources = mysqli_fetch_all($result, MYSQLI_ASSOC);
            ?>
            <?php if (!empty($resources)): ?>
                <h4>Your Resources:</h4>
                <?php foreach ($resources as $resource): ?>
                    <div class="resource">
                        <div>
                            <strong><?php echo htmlspecialchars($resource['topic_name']); ?></strong><br>
                            <div class="resource-files">
                                <?php if ($resource['file_path_1']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['file_path_1']); ?>" download>Download Resource 1</a>
                                <?php elseif ($resource['url_1']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['url_1']); ?>" target="_blank">Access Resource 1</a>
                                <?php endif; ?>
                                <?php if ($resource['file_path_2']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['file_path_2']); ?>" download>Download Resource 2</a>
                                <?php elseif ($resource['url_2']): ?>
                                    <a href="<?php echo htmlspecialchars($resource['url_2']); ?>" target="_blank">Access Resource 2</a>
                                <?php endif; ?>
                            </div>
                            <small>Added on: <?php echo $resource['created_at']; ?></small>
                        </div>
                        <div class="actions">
                            <a href="dashboard.php?delete_resource=<?php echo $resource['id']; ?>"
                               class="delete"
                               onclick="return confirm('Are you sure you want to delete this resource?');">
                                Delete
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center;">
                    <img src="images/mr_edu_thinking.png" alt="Mr. Edu Thinking" style="max-width: 150px;">
                    <p>You haven't added any resources yet.</p>
                </div>
            <?php endif; ?>

        <?php elseif ($role === 'leader'): ?>


            <div class="stats-section">
                <div class="stat-card">
                    <h4>Total Users</h4>
                    <p><?php echo $total_users; ?></p>
                </div>
                <div class="stat-card">
                    <h4>Total Resources</h4>
                    <p><?php echo $total_resources; ?></p>
                </div>
                <div class="stat-card">
                    <h4>Total Students</h4>
                    <p><?php echo $total_students; ?></p>
                </div>
                <div class="stat-card">
                    <h4>Total Team Members</h4>
                    <p><?php echo $total_team_members; ?></p>
                </div>
                <div class="stat-card">
                    <h4>Total Leaders</h4>
                    <p><?php echo $total_leaders; ?></p>
                </div>
            </div>

            <h3>Leader Dashboard</h3>
            <div class="admin-actions">
                <p><a href="manage_users.php" class="admin-action add">Manage Users</a></p>
                <p><a href="manage_resources.php" class="admin-action add">Manage Resources</a></p>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2025 EduGates. All rights reserved.</p>
        <p><a href="logout.php">Logout</a></p>
    </footer>
    </body>
    </html>
<?php mysqli_close($conn); ?>