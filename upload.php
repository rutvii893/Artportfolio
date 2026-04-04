<?php
$page_title = "Upload Artwork - Art Portfolio";
$page_heading = "Upload New Artwork";
require_once 'includes/header.php';

$user_email = $_SESSION['user_email'];
$user_res = $conn->prepare("SELECT id FROM users WHERE email=?");
$user_res->bind_param("s", $user_email);
$user_res->execute();
$user_id = $user_res->get_result()->fetch_assoc()['id'];

if($_SERVER['REQUEST_METHOD']=="POST"){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $date_created = $_POST['date'];

    $target_dir = "uploads/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = basename($_FILES["artwork"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name;

    if(move_uploaded_file($_FILES["artwork"]["tmp_name"], $target_file)){
        $stmt = $conn->prepare("INSERT INTO artworks (user_id, title, description, category, date_created, file_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user_id, $title, $description, $category, $date_created, $target_file);
        $stmt->execute();
        $stmt->close();
        $success = "Artwork uploaded successfully!";
    } else {
        $error = "Failed to upload artwork.";
    }
}
?>

<div style="max-width: 700px; margin: 0 auto;">
    <div class="card">
        <?php if(isset($success)): ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div style="background: #ffebee; color: #c62828; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Artwork Title</label>
                <input type="text" name="title" placeholder="e.g. Sunset in the Valley" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4" placeholder="Tell us about your inspiration..." required></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="">--Select--</option>
                        <option value="Digital Art">Digital Art</option>
                        <option value="Sketch">Sketch</option>
                        <option value="Watercolor">Watercolor</option>
                        <option value="Canvas">Canvas</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Date Created</label>
                    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>

            <div class="form-group" style="margin-top: 1rem; padding: 2rem; border: 2px dashed var(--primary-light); border-radius: 20px; text-align: center;">
                <label style="margin-bottom: 1rem;">Select Image File</label>
                <input type="file" name="artwork" accept="image/*" required style="border: none; padding: 0;">
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">High quality JPG, PNG or WEBP (Max 5MB)</p>
            </div>

            <div class="mt-4" style="display: flex; gap: 1rem; align-items: center;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Upload Artwork</button>
                <a href="overview.php" class="btn" style="flex: 1;">Cancel & Go Back</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
