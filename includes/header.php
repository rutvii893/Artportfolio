<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in for protected pages
$current_page = basename($_SERVER['PHP_SELF']);
$public_pages = ['signin.php', 'login.php', 'aboutus.php', 'contactus.php'];

if (!isset($_SESSION['user_email']) && !in_array($current_page, $public_pages)) {
    header("Location: signin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Art Portfolio'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="app-container">
        <?php if (isset($_SESSION['user_email'])): ?>
        <aside class="sidebar" id="sidebar">
            <h2>Art Portfolio</h2>
            <nav>
                <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Dashboard</a>
                <a href="personal-details.php" class="<?php echo $current_page == 'personal-details.php' ? 'active' : ''; ?>">My Profile</a>
                <a href="overview.php" class="<?php echo $current_page == 'overview.php' ? 'active' : ''; ?>">Gallery</a>
                <a href="upload.php" class="<?php echo $current_page == 'upload.php' ? 'active' : ''; ?>">Upload Art</a>
                <a href="aboutus.php" class="<?php echo $current_page == 'aboutus.php' ? 'active' : ''; ?>">About Us</a>
                <a href="contactus.php" class="<?php echo $current_page == 'contactus.php' ? 'active' : ''; ?>">Contact Us</a>
                <a href="settings.php" class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">Settings</a>
                <a href="logout.php">Log Out</a>
            </nav>
        </aside>
        <?php endif; ?>

        <main class="main-content <?php echo !isset($_SESSION['user_email']) ? 'full-width' : ''; ?>">
            <header>
                <div>
                    <h1><?php echo isset($page_heading) ? $page_heading : 'Art Portfolio'; ?></h1>
                </div>
                <div class="header-nav" style="display: flex; gap: 2rem; align-items: center;">
                    <a href="index.php" style="text-decoration: none; color: var(--text-muted); font-weight: 500;">Home</a>
                    <a href="aboutus.php" style="text-decoration: none; color: var(--text-muted); font-weight: 500;">About</a>
                    <a href="contactus.php" style="text-decoration: none; color: var(--text-muted); font-weight: 500;">Contact</a>
                </div>
                <?php if (isset($_SESSION['user_email'])): ?>
                <div class="user-profile">
                    <span><?php echo $_SESSION['user_name']; ?></span>
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name']); ?>&background=d9a299&color=fff" width="40" height="40" alt="Avatar">
                </div>
                <?php else: ?>
                <div class="auth-links">
                    <a href="signin.php" class="btn btn-primary">Sign In</a>
                    <a href="login.php" class="btn">Register</a>
                </div>
                <?php endif; ?>
            </header>
