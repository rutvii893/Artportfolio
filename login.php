<?php
$page_title = "Register - Art Portfolio";
$page_heading = "Create Account";
require_once 'includes/header.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $gender = $_POST['gender'] ?? '';
    $birthday = $_POST['birthday'];

    if(empty($name) || empty($email) || empty($pass) || empty($gender) || empty($birthday)){
        $error = "All fields are required!";
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        if($check->get_result()->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            // Hash the password for security
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO users (name,email,password,gender,birthday) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $name, $email, $hashed_pass, $gender, $birthday);
            $stmt->execute();
            $stmt->close();

            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            setcookie("user_email", $email, time() + 86400, "/");

            echo "<script>alert('Registration Successful!'); window.location.href='index.php';</script>";
            exit();
        }
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-card card" style="max-width: 550px;">
        <h1>Register</h1>
        <?php if(isset($error)): ?>
            <div class="error-msg" style="color: #e74c3c; margin-bottom: 1rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimum 6 characters" required>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <div style="display: flex; gap: 1.5rem; margin-top: 0.5rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: normal;">
                        <input type="radio" name="gender" value="male" required> Male
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: normal;">
                        <input type="radio" name="gender" value="female"> Female
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: normal;">
                        <input type="radio" name="gender" value="other"> Other
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Birthday</label>
                <input type="date" name="birthday" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Create Account</button>
            <div class="mt-4 text-center">
                <span>Already have an account? <a href="signin.php" style="color: var(--primary-color);">Sign in here</a></span>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
