<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Restrict access to team members only
require_login('team_member');

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topic_name = trim($_POST['topic_name']);
    $level = $_POST['level'];
    $resource_type_1 = $_POST['resource_type_1'];
    $resource_type_2 = $_POST['resource_type_2'] ?? 'none';

    // Validate basic inputs
    if (empty($topic_name) || !in_array($level, ['1', '2', '3', '4'])) {
        $error = "Please fill all fields correctly.";
    } elseif ($resource_type_1 === 'none') {
        $error = "Please provide at least the first resource (file or URL).";
    } else {
        $file_path_1 = null;
        $url_1 = null;
        $file_path_2 = null;
        $url_2 = null;

        // Handle Resource 1
        if ($resource_type_1 === 'file') {
            if (!isset($_FILES['resource_file_1']) || $_FILES['resource_file_1']['error'] === UPLOAD_ERR_NO_FILE) {
                $error = "Please upload a file for Resource 1.";
            } else {
                $file_1 = $_FILES['resource_file_1'];
                $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                $max_size = 5 * 1024 * 1024; // 5MB max size

                if (!in_array($file_1['type'], $allowed_types)) {
                    $error = "Only PDF and Word documents are allowed for Resource 1.";
                } elseif ($file_1['size'] > $max_size) {
                    $error = "Resource 1 file size exceeds 5MB limit.";
                } else {
                    $file_1_extension = pathinfo($file_1['name'], PATHINFO_EXTENSION);
                    $unique_filename_1 = uniqid('resource_', true) . '.' . $file_1_extension;
                    $file_path_1 = 'uploads/' . $unique_filename_1;

                    if (!move_uploaded_file($file_1['tmp_name'], $file_path_1)) {
                        $error = "Failed to upload Resource 1 file.";
                    }
                }
            }
        } elseif ($resource_type_1 === 'url') {
            $url_1 = trim($_POST['resource_url_1']);
            if (empty($url_1) || !filter_var($url_1, FILTER_VALIDATE_URL)) {
                $error = "Please provide a valid URL for Resource 1.";
            }
        }

        // Handle Resource 2 (optional)
        if (!$error && $resource_type_2 !== 'none') {
            if ($resource_type_2 === 'file') {
                if (!isset($_FILES['resource_file_2']) || $_FILES['resource_file_2']['error'] === UPLOAD_ERR_NO_FILE) {
                    $error = "Please upload a file for Resource 2.";
                } else {
                    $file_2 = $_FILES['resource_file_2'];
                    $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                    $max_size = 5 * 1024 * 1024; // 5MB max size

                    if (!in_array($file_2['type'], $allowed_types)) {
                        $error = "Only PDF and Word documents are allowed for Resource 2.";
                    } elseif ($file_2['size'] > $max_size) {
                        $error = "Resource 2 file size exceeds 5MB limit.";
                    } else {
                        $file_2_extension = pathinfo($file_2['name'], PATHINFO_EXTENSION);
                        $unique_filename_2 = uniqid('resource_', true) . '.' . $file_2_extension;
                        $file_path_2 = 'uploads/' . $unique_filename_2;

                        if (!move_uploaded_file($file_2['tmp_name'], $file_path_2)) {
                            $error = "Failed to upload Resource 2 file.";
                            if ($file_path_1) unlink($file_path_1);
                        }
                    }
                }
            } elseif ($resource_type_2 === 'url') {
                $url_2 = trim($_POST['resource_url_2']);
                if (empty($url_2) || !filter_var($url_2, FILTER_VALIDATE_URL)) {
                    $error = "Please provide a valid URL for Resource 2.";
                }
            }
        }

        if (!$error) {
            // Insert new resource
            $sql = "INSERT INTO resources (topic_name, file_path_1, url_1, file_path_2, url_2, level, added_by) 
                    VALUES ('$topic_name', " . ($file_path_1 ? "'$file_path_1'" : "NULL") . ", " . ($url_1 ? "'$url_1'" : "NULL") . ", " .
                ($file_path_2 ? "'$file_path_2'" : "NULL") . ", " . ($url_2 ? "'$url_2'" : "NULL") . ", '$level', '$user_id')";
            if (mysqli_query($conn, $sql)) {
                header('Location: dashboard.php');
                exit();
            } else {
                $error = "Failed to add resource: " . mysqli_error($conn);
                if ($file_path_1) unlink($file_path_1);
                if ($file_path_2) unlink($file_path_2);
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
        <title>Add Resource - EduGates</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
        <style>
            .resource-option {
                margin-bottom: 10px;
            }
            .resource-option input[type="radio"] {
                margin-right: 5px;
            }
            .resource-input {
                display: none;
                margin-top: 5px;
            }
            .resource-input.active {
                display: block;
            }
        </style>
        <script>
            function toggleResourceInput(resourceNum) {
                const fileInput = document.getElementById(`resource_file_${resourceNum}_input`);
                const urlInput = document.getElementById(`resource_url_${resourceNum}_input`);
                const fileRadio = document.getElementById(`file_${resourceNum}`);
                const urlRadio = document.getElementById(`url_${resourceNum}`);
                const noneRadio = document.getElementById(`none_${resourceNum}`);

                if (fileRadio && fileRadio.checked) {
                    fileInput.classList.add('active');
                    urlInput.classList.remove('active');
                } else if (urlRadio && urlRadio.checked) {
                    fileInput.classList.remove('active');
                    urlInput.classList.add('active');
                } else if (noneRadio && noneRadio.checked) {
                    fileInput.classList.remove('active');
                    urlInput.classList.remove('active');
                }
            }
        </script>
    </head>
    <body>
    <div class="header">
        <a href="index.php"><img src="images/logo.png" alt="EduGates Logo" style="width: 150px;"></a>
        <h2>Add Resource - EduGates</h2>
    </div>

    <main>
        <div style="text-align: center;">
            <img src="images/mr_edu_thumbsup.png" alt="Mr. Edu Thumbs Up" style="max-width: 150px;">
        </div>

        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <label>Topic Name: <input type="text" name="topic_name" required></label><br>

            <h4>Resource 1 (Required)</h4>
            <div class="resource-option">
                <label><input type="radio" name="resource_type_1" id="file_1" value="file" onclick="toggleResourceInput(1)" checked> Upload File</label>
                <label><input type="radio" name="resource_type_1" id="url_1" value="url" onclick="toggleResourceInput(1)"> Provide URL</label>
            </div>
            <div id="resource_file_1_input" class="resource-input active">
                <label>File (PDF/Word, max 5MB): <input type="file" name="resource_file_1" accept=".pdf,.doc,.docx"></label>
            </div>
            <div id="resource_url_1_input" class="resource-input">
                <label>URL: <input type="url" name="resource_url_1"></label>
            </div>

            <h4>Resource 2 (Optional)</h4>
            <div class="resource-option">
                <label><input type="radio" name="resource_type_2" id="none_2" value="none" onclick="toggleResourceInput(2)" checked> None</label>
                <label><input type="radio" name="resource_type_2" id="file_2" value="file" onclick="toggleResourceInput(2)"> Upload File</label>
                <label><input type="radio" name="resource_type_2" id="url_2" value="url" onclick="toggleResourceInput(2)"> Provide URL</label>
            </div>
            <div id="resource_file_2_input" class="resource-input">
                <label>File (PDF/Word, max 5MB): <input type="file" name="resource_file_2" accept=".pdf,.doc,.docx"></label>
            </div>
            <div id="resource_url_2_input" class="resource-input">
                <label>URL: <input type="url" name="resource_url_2"></label>
            </div>

            <label>Level:
                <select name="level" required>
                    <option value="" disabled selected>Select level</option>
                    <option value="1">Level 1</option>
                    <option value="2">Level 2</option>
                    <option value="3">Level 3</option>
                    <option value="4">Level 4</option>
                </select>
            </label><br>
            <button type="submit">Add Resource</button>
        </form>
        <p style="text-align: center;"><a href="dashboard.php" class="admin-action add">Back to Dashboard</a></p>
    </main>

    <footer>
        <p>© 2025 EduGates. All rights reserved.</p>
        <p><a href="logout.php">Logout</a></p>
    </footer>
    </body>
    </html>
<?php mysqli_close($conn); ?>