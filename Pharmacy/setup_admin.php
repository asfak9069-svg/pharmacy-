<?php
include 'config/db.php';

$email = 'admin@pharmacy.com';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
$name = 'Admin';
$role = 'admin';

// Check if admin exists
$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check) > 0){
    echo "<h3>Admin user already exists!</h3>";
    // Optional: Update password just in case
    mysqli_query($conn, "UPDATE users SET password='$hash' WHERE email='$email'");
    echo "<p>Password reset to 'admin123'.</p>";
} else {
    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hash', '$role')";
    if(mysqli_query($conn, $sql)){
        echo "<h3>Admin account created successfully!</h3>";
        echo "<p>Email: $email<br>Password: $password</p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

echo '<br><a href="login.php">Go to Login</a>';
?>
