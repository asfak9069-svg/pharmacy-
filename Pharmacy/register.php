<?php
include 'config/db.php';
session_start();

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "Email already exists!";
    } else {
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
        if(mysqli_query($conn, $sql)){
            $_SESSION['message'] = "Registration successful! Please login.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Pharmacy</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
        <div class="form-container">
            <h2 style="text-align: center; margin-bottom: 20px; color: var(--primary);">Create Account</h2>
            <?php if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                </div>
                <button type="submit" name="register" class="btn btn-primary" style="width: 100%;">Register</button>
                <div style="text-align: center; margin-top: 20px;">
                    <p style="margin-bottom: 10px;">Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 600;">Login</a></p>
                    <a href="index.php" style="color: #666; font-size: 14px; text-decoration: none;">&larr; Back to Home</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
