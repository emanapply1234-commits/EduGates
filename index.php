<?php
require_once 'includes/auth.php';

// Redirect logged-in users to the dashboard

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to EduGates</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero-section {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, rgba(107, 63, 160, 0.1), rgba(139, 92, 246, 0.1));
            border-radius: var(--border-radius);
            margin-bottom: 30px;
        }
        .hero-section h1 {
            font-size: 2.5rem;
            color: var(--primary-purple);
            margin-bottom: 15px;
        }
        .hero-section p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 20px;
        }
        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .cta-button {
            display: inline-block;
            padding: 12px 25px;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
            text-decoration: none;
        }
        .cta-button.primary {
            background: var(--primary-purple);
            color: var(--white);
        }
        .cta-button.primary:hover {
            background: #5A347F;
            transform: translateY(-2px);
        }
        .cta-button.secondary {
            background: var(--white);
            color: var(--primary-purple);
            border: 2px solid var(--primary-purple);
        }
        .cta-button.secondary:hover {
            background: var(--primary-purple);
            color: var(--white);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<main>
    <div class="hero-section">
        <img src="images/mr_edu_hello.png" alt="Mr. Edu Welcoming" style="max-width: 200px;">
        <h1>Welcome to EduGates!</h1>
        <p>Join a vibrant learning community where students can access educational resources, team members can contribute content, and leaders oversee the platform.</p>
        <div class="cta-buttons">
            <a href="register.php" class="cta-button primary">Register as a Student</a>
            <a href="login.php" class="cta-button secondary">Login</a>
        </div>
    </div>
</main>

<footer>
    <p>© 2025 EduGates. All rights reserved.</p>
</footer>
</body>
</html>