<?php
$page_title = "Settings - Art Portfolio";
$page_heading = "Account Settings";
require_once 'includes/header.php';

$user_email = $_SESSION['user_email'];

// Get user info
$stmt = $conn->prepare("SELECT id, name, email FROM users WHERE email=?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
$user_id = $user_data['id'];
$stmt->close();

// Ensure user has a settings row
$stmt = $conn->prepare("SELECT * FROM settings WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$settings = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$settings){
    $conn->query("INSERT INTO settings (user_id) VALUES ($user_id)");
    $stmt = $conn->prepare("SELECT * FROM settings WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $settings = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Update settings and user info
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'] ?? $user_data['name'];
    $new_email = $_POST['email'] ?? $user_data['email'];
    $theme = $_POST['theme'] ?? 'Light';
    $gallery = $_POST['gallery'] ?? 'Grid';
    $lang = $_POST['lang'] ?? 'English';
    $insta = $_POST['insta'] ?? '';
    $uploadNotif = isset($_POST['uploadNotif']) ? 1 : 0;
    $commentNotif = isset($_POST['commentNotif']) ? 1 : 0;

    // Update users table
    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $new_email, $user_id);
    if($stmt->execute()){
        $_SESSION['user_email'] = $new_email;
        $_SESSION['user_name'] = $name;
    }
    $stmt->close();

    // Update settings table
    $stmt = $conn->prepare("UPDATE settings 
            SET theme=?, gallery=?, lang=?, insta=?, uploadNotif=?, commentNotif=? 
            WHERE user_id=?");
    $stmt->bind_param("ssssiii", $theme, $gallery, $lang, $insta, $uploadNotif, $commentNotif, $user_id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Settings updated successfully!'); window.location.href='settings.php';</script>";
}
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="card">
        <form method="post" action="">
            <section class="settings-section" style="margin-bottom: 3rem;">
                <h3 style="margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--primary-light);">Basic Information</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label>Display Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($user_data['name']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>">
                    </div>
                </div>
            </section>

            <section class="settings-section" style="margin-bottom: 3rem;">
                <h3 style="margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--primary-light);">Preferences</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label>Theme</label>
                        <select name="theme">
                            <option <?php if($settings['theme']=="Light") echo "selected"; ?>>Light</option>
                            <option <?php if($settings['theme']=="Dark") echo "selected"; ?>>Dark</option>
                            <option <?php if($settings['theme']=="Pastel") echo "selected"; ?>>Pastel</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gallery View</label>
                        <select name="gallery">
                            <option <?php if($settings['gallery']=="Grid") echo "selected"; ?>>Grid</option>
                            <option <?php if($settings['gallery']=="List") echo "selected"; ?>>List</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Language</label>
                        <select name="lang">
                            <option <?php if($settings['lang']=="English") echo "selected"; ?>>English</option>
                            <option <?php if($settings['lang']=="Hindi") echo "selected"; ?>>Hindi</option>
                            <option <?php if($settings['lang']=="Spanish") echo "selected"; ?>>Spanish</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Instagram URL</label>
                        <input type="text" name="insta" value="<?php echo htmlspecialchars($settings['insta']); ?>" placeholder="https://instagram.com/yourprofile">
                    </div>
                </div>
            </section>

            <section class="settings-section" style="margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--primary-light);">Notifications</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <label style="display: flex; align-items: center; gap: 1rem; cursor: pointer; font-weight: normal;">
                        <input type="checkbox" name="uploadNotif" <?php if($settings['uploadNotif']) echo "checked"; ?> style="width: auto;">
                        Enable upload reminders and weekly updates
                    </label>
                    <label style="display: flex; align-items: center; gap: 1rem; cursor: pointer; font-weight: normal;">
                        <input type="checkbox" name="commentNotif" <?php if($settings['commentNotif']) echo "checked"; ?> style="width: auto;">
                        Notify me when someone comments on my artwork
                    </label>
                </div>
            </section>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary" style="min-width: 200px;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
