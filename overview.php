<?php
$page_title = "Art Collection - Art Portfolio";
$page_heading = "My Art Collection";
require_once 'includes/header.php';

$user_email = $_SESSION['user_email'];
$user_res = $conn->prepare("SELECT id FROM users WHERE email=?");
$user_res->bind_param("s", $user_email);
$user_res->execute();
$user_id = $user_res->get_result()->fetch_assoc()['id'];

$category_filter = isset($_GET['category']) ? $_GET['category'] : 'All';

if ($category_filter !== 'All') {
    $art_stmt = $conn->prepare("SELECT * FROM artworks WHERE user_id=? AND category=? ORDER BY date_created DESC");
    $art_stmt->bind_param("is", $user_id, $category_filter);
    $art_stmt->execute();
    $artworks = $art_stmt->get_result();
} else {
    $artworks = $conn->query("SELECT * FROM artworks WHERE user_id='$user_id' ORDER BY date_created DESC");
}
?>

<div class="gallery-header" style="text-align: center; margin-bottom: 3rem;">
    <p style="color: var(--text-muted); font-size: 1.1rem;">Explore and manage your creative journey.</p>
    
    <div class="category-filters" style="display: flex; justify-content: center; gap: 1rem; margin-top: 1.5rem;">
        <a href="overview.php" class="btn <?php echo $category_filter == 'All' ? 'btn-primary' : ''; ?>">All Works</a>
        <a href="overview.php?category=Digital Art" class="btn <?php echo $category_filter == 'Digital Art' ? 'btn-primary' : ''; ?>">Digital</a>
        <a href="overview.php?category=Sketch" class="btn <?php echo $category_filter == 'Sketch' ? 'btn-primary' : ''; ?>">Sketches</a>
        <a href="overview.php?category=Watercolor" class="btn <?php echo $category_filter == 'Watercolor' ? 'btn-primary' : ''; ?>">Watercolors</a>
    </div>
</div>

<div class="art-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
    <?php if($artworks->num_rows > 0): ?>
        <?php while($art = $artworks->fetch_assoc()): ?>
            <div class="card art-card-item" data-category="<?php echo htmlspecialchars($art['category']); ?>" style="padding: 0; overflow: hidden; height: 100%;">
                <div style="height: 250px; overflow: hidden;">
                    <img src="<?php echo htmlspecialchars($art['file_path']); ?>" 
                         alt="<?php echo htmlspecialchars($art['title']); ?>" 
                         style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;"
                         onmouseover="this.style.transform='scale(1.1)'"
                         onmouseout="this.style.transform='scale(1)'">
                </div>
                <div style="padding: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                        <h3 style="font-size: 1.2rem;"><?php echo htmlspecialchars($art['title']); ?></h3>
                        <span style="font-size: 0.7rem; background: var(--primary-light); color: var(--primary-dark); padding: 0.2rem 0.6rem; border-radius: 20px; font-weight: 700; text-transform: uppercase;">
                            <?php echo htmlspecialchars($art['category']); ?>
                        </span>
                    </div>
                    <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1rem; line-height: 1.4;">
                        <?php echo htmlspecialchars($art['description']); ?>
                    </p>
                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f0e0df; pt: 1rem; margin-top: 1rem; padding-top: 1rem;">
                        <span style="font-size: 0.8rem; color: var(--text-muted);">
                            Created on <?php echo date("M j, Y", strtotime($art['date_created'])); ?>
                        </span>
                        <a href="#" style="color: var(--primary-color); font-weight: 600; text-decoration: none; font-size: 0.9rem;">View Details</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 4rem;">
            <p style="font-size: 1.2rem; color: var(--text-muted); mb: 1.5rem;">Your gallery is empty. Time to showcase your talent!</p>
            <a href="upload.php" class="btn btn-primary">Upload Your First Artwork</a>
        </div>
    <?php endif; ?>
</div>

<script>
    function filterCategory(category) {
        const items = document.querySelectorAll('.art-card-item');
        items.forEach(item => {
            if (category === 'All' || item.getAttribute('data-category') === category) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>

<?php require_once 'includes/footer.php'; ?>
