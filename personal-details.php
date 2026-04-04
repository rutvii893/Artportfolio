<?php
$page_title = "My Profile - Art Portfolio";
$page_heading = "Personal Details";
require_once 'includes/header.php';

$user_email = $_SESSION['user_email'];
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
?>

<div class="profile-container" style="max-width: 800px; margin: 0 auto;">
    <div class="card" style="display: flex; gap: 3rem; align-items: center; padding: 3rem;">
        <div class="profile-image">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_data['name']); ?>&size=200&background=d9a299&color=fff" 
                 alt="Profile Picture" 
                 style="border-radius: 30px; box-shadow: var(--shadow);">
        </div>
        <div class="profile-info" style="flex: 1;">
            <h2 style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($user_data['name']); ?></h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem;"><?php echo htmlspecialchars($user_data['email']); ?></p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div class="info-item">
                    <label style="font-weight: 700; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 0.3rem;">Gender</label>
                    <span style="font-size: 1.1rem; font-weight: 500;"><?php echo ucfirst(htmlspecialchars($user_data['gender'])); ?></span>
                </div>
                <div class="info-item">
                    <label style="font-weight: 700; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 0.3rem;">Birthday</label>
                    <span style="font-size: 1.1rem; font-weight: 500;"><?php echo date("F j, Y", strtotime($user_data['birthday'])); ?></span>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="settings.php" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>
    </div>

    <?php
    // Fetch a few artworks to show "Recent Work" section
    $art_stmt = $conn->prepare("SELECT * FROM artworks WHERE user_id = ? ORDER BY date_created DESC LIMIT 3");
    $art_stmt->bind_param("i", $user_data['id']);
    $art_stmt->execute();
    $artworks = $art_stmt->get_result();
    
    if ($artworks->num_rows > 0): ?>
    <div class="mt-4">
        <h3 style="margin-bottom: 1.5rem;">Recent Artworks</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem;">
            <?php while($row = $artworks->fetch_assoc()): ?>
                <div class="card" style="padding: 1rem;">
                    <img src="<?php echo htmlspecialchars($row['file_path']); ?>" style="width: 100%; height: 150px; object-fit: cover; border-radius: 12px; margin-bottom: 0.8rem;">
                    <h4 style="font-size: 1rem;"><?php echo htmlspecialchars($row['title']); ?></h4>
                    <p style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['category']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>