<?php
session_start();
require_once 'config/db.php';
$page_title = "Welcome - Art Portfolio";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <style>
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?auto=format&fit=crop&q=80&w=1200');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
        }
        .hero-content {
            max-width: 800px;
            padding: 2rem;
            animation: fadeInUp 1s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: white;
            letter-spacing: -2px;
        }
        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
        }
        .nav-guest {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding: 2rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }
    </style>
</head>
<body>
    <nav class="nav-guest">
        <div class="logo">
            <h2 style="color: white; margin: 0;">Art Portfolio</h2>
        </div>
        <div style="display: flex; gap: 1.5rem;">
            <a href="aboutus.php" style="color: white; text-decoration: none; font-weight: 500;">About</a>
            <a href="contactus.php" style="color: white; text-decoration: none; font-weight: 500;">Contact</a>
            <?php if(isset($_SESSION['user_email'])): ?>
                <a href="index.php" class="btn btn-primary">Dashboard</a>
            <?php else: ?>
                <a href="signin.php" class="btn">Sign In</a>
                <a href="login.php" class="btn btn-primary">Join Now</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-content">
            <h1>Capture Your Creativity</h1>
            <p>The premium space to organize, showcase, and celebrate your artistic journey. From sketches to digital masterpieces.</p>
            <div style="display: flex; gap: 1.5rem; justify-content: center;">
                <a href="login.php" class="btn btn-primary" style="padding: 1.2rem 2.5rem; font-size: 1.1rem;">Get Started</a>
                <a href="aboutus.php" class="btn" style="padding: 1.2rem 2.5rem; font-size: 1.1rem; background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3);">Learn More</a>
            </div>
        </div>
    </div>

    <section style="padding: 5rem 2rem; background: white; text-align: center;">
        <h2 style="margin-bottom: 4rem;">Why Choose Art Portfolio?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; max-width: 1200px; margin: 0 auto;">
            <div>
                <h3 style="margin-bottom: 1rem;">Seamless Organization</h3>
                <p style="color: var(--text-muted);">Categorize your works into sketches, digital art, watercolors, and more with ease.</p>
            </div>
            <div>
                <h3 style="margin-bottom: 1rem;">Premium Display</h3>
                <p style="color: var(--text-muted);">Your art deserves a beautiful frame. Our modern UI puts your creativity center stage.</p>
            </div>
            <div>
                <h3 style="margin-bottom: 1rem;">Secure Storage</h3>
                <p style="color: var(--text-muted);">Your connection and data are maintained with industry-standard security practices.</p>
            </div>
        </div>
    </section>

    <footer style="padding: 3rem; background: var(--bg-color); text-align: center; border-top: 1px solid var(--primary-light);">
        <p>&copy; <?php echo date("Y"); ?> Rutvi's Art Portfolio. All rights reserved.</p>
    </footer>
</body>
</html>
