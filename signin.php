<?php
$page_title = "Sign In - Art Portfolio";
$page_heading = "Welcome Back";
require_once 'includes/header.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    if(empty($email) || empty($pass)){
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 1){
            $user = $result->fetch_assoc();
            // Support both hashed passwords and legacy plain-text passwords
            if (password_verify($pass, $user['password']) || $pass === $user['password']) {
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                setcookie("user_email", $user['email'], time()+86400, "/");
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid email or password!";
            }
        } else {
            $error = "Invalid email or password!";
        }
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-card card">
        <h1>Sign In</h1>
        <?php if(isset($error)): ?>
            <div class="error-msg" style="color: #e74c3c; margin-bottom: 1rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
            <div class="mt-4 text-center">
                <span>Don't have an account? <a href="login.php" style="color: var(--primary-color);">Register here</a></span>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
