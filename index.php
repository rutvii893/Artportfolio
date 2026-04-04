<?php
$page_title = "Home - Art Portfolio";
$page_heading = "Dashboard";
require_once 'includes/header.php';
?>

<div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
    <div class="card" style="padding: 1.5rem; text-align: center;">
        <h3 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase;">Total Artworks</h3>
        <p style="font-size: 2rem; font-weight: 700; margin-top: 0.5rem;">
            <?php 
            $res = $conn->query("SELECT COUNT(*) as count FROM artworks WHERE user_id = (SELECT id FROM users WHERE email='".$_SESSION['user_email']."')");
            echo $res->fetch_assoc()['count'];
            ?>
        </p>
    </div>
    <div class="card" style="padding: 1.5rem; text-align: center; border-left: 4px solid var(--accent-color);">
        <h3 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase;">Latest Upload</h3>
        <p style="font-size: 1rem; font-weight: 600; margin-top: 0.5rem; color: var(--accent-color);">
            Today
        </p>
    </div>
    <div class="card" style="padding: 1.5rem; text-align: center; border-left: 4px solid var(--primary-color);">
        <h3 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase;">Profile Status</h3>
        <p style="font-size: 1rem; font-weight: 600; margin-top: 0.5rem;">Active</p>
    </div>
</div>

<div class="category-grid">
    <div class="card category-card" style="background-image: url('https://images.unsplash.com/photo-1549490349-8643362247b5?auto=format&fit=crop&q=80&w=600'); background-size: cover; background-position: center;">
        <div class="overlay-text">
            <h3>Sketches</h3>
            <p>Traditional hand-drawn artworks.</p>
            <a href="overview.php?category=Sketch" class="btn btn-primary mt-2">Explore</a>
        </div>
    </div>
    <div class="card category-card" style="background-image: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=600'); background-size: cover; background-position: center;">
        <div class="overlay-text">
            <h3>Digital Art</h3>
            <p>Modern digital illustrations and designs.</p>
            <a href="overview.php?category=Digital Art" class="btn btn-primary mt-2">Explore</a>
        </div>
    </div>
</div>

<div class="mt-4" style="display: flex; gap: 1rem;">
    <a href="upload.php" class="btn btn-primary">Upload New Work</a>
    <a href="overview.php" class="btn">View Gallery</a>
</div>

<?php require_once 'includes/footer.php'; ?>
