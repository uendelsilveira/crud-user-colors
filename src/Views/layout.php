<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD User and Colors</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <nav>
        <div class="nav-logo">
            <a href="index.php">
                <img src="images/logo_US.png" alt="Logo" class="logo">
            </a>
        </div>
        <div class="nav-links">
            <a href="index.php?action=list_user">Users</a>
            <a href="index.php?action=list_color">Colors</a>
            <a href="index.php?action=reports">Reports</a>
            <?php if (isset($_SESSION['admin_username'])): ?>
                <a href="index.php?action=logout" class="user-logout">
                    <?= htmlspecialchars($_SESSION['admin_username']) ?> 🚪
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <main>
        <?php
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-error" style="background: #fee; border: 1px solid #fcc; color: #c00; padding: 15px; border-radius: 8px; margin-bottom: 20px;">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success" style="background: #efe; border: 1px solid #cfc; color: #0a0; padding: 15px; border-radius: 8px; margin-bottom: 20px;">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        ?>
        <!-- Content will be loaded here by views -->
