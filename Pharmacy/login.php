<?php
include 'config/db.php';
session_start();

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($pass, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_role'] = $row['role'];
            
            if($row['role'] == 'admin'){
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Pharmacy</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
        <div class="form-container">
            <h2 style="text-align: center; margin-bottom: 20px; color: var(--primary);">Welcome Back</h2>
            <?php 
            if(isset($_SESSION['message'])) { echo "<p style='color:green; text-align:center;'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); }
            if(isset($error)) { echo "<p style='color:red; text-align:center;'>$error</p>"; } 
            ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">Login</button>
                <div style="text-align: center; margin-top: 20px;">
                    <p style="margin-bottom: 10px;">New here? <a href="register.php" style="color: var(--primary); font-weight: 600;">Register Account</a></p>
                    <a href="index.php" style="color: #666; font-size: 14px; text-decoration: none;">&larr; Back to Home</a>
                </div>
                <div style="text-align: center; margin-top: 20px; font-size: 12px; color: #94a3b8; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 10px;">
                    Admin: admin@pharmacy.com / admin123
                </div>
            </form>
        </div>
    </div>
</body>
</html>
