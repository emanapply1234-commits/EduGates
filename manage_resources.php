<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Restrict access to leaders only
require_login('leader');

// Handle resource deletion
if (isset($_GET['delete_resource'])) {
    $resource_id = (int)$_GET['delete_resource'];
    // Fetch the resource to get the file paths
    $sql = "SELECT file_path_1, file_path_2 FROM resources WHERE id = '$resource_id'";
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
        $sql = "DELETE FROM resources WHERE id = '$resource_id'";
        mysqli_query($conn, $sql);
    }
    header('Location: manage_resources.php');
    exit();
}

// Fetch all resources
$sql = "SELECT r.*, u.username AS added_by_name 
        FROM resources r 
        JOIN users u ON r.added_by = u.id 
        ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $sql);
$resources = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Resources - EduGates</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .resource-files {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
    </style>
</head>
<body>


<main>
    <div style="text-align: center;">
        <img src="images/mr_edu_excited.png" alt="Mr. Edu Writing" style="max-width: 150px;">
    </div>

    <h3>All Resources</h3>
    <?php if (!empty($resources)): ?>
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
                    <small>Level: <?php echo htmlspecialchars($resource['level']); ?></small><br>
                    <small>Added by: <?php echo htmlspecialchars($resource['added_by_name']); ?> on <?php echo $resource['created_at']; ?></small>
                </div>
                <div class="actions">
                    <a href="manage_resources.php?delete_resource=<?php echo $resource['id']; ?>"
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
            <p>No resources have been added yet.</p>
        </div>
    <?php endif; ?>

    <p style="text-align: center;"><a href="dashboard.php" class="admin-action add">Back to Dashboard</a></p>
</main>

<footer>
    <p>© 2025 EduGates. All rights reserved.</p>
    <p><a href="logout.php">Logout</a></p>
</footer>
</body>
</html>
<?php mysqli_close($conn); ?>
