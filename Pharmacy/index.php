<?php
include 'config/db.php';
session_start();

// Add to Cart Logic
if(isset($_POST['add_to_cart'])){
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $medicine_id = $_POST['medicine_id'];
    $quantity = 1; // Default 1
    
    // Check if already in cart
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND medicine_id='$medicine_id'");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND medicine_id='$medicine_id'");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, medicine_id, quantity) VALUES ('$user_id', '$medicine_id', '$quantity')");
    }
    
    $message = "Added to cart!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home - Online Pharmacy</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">💊 Pharmacy</a>
    <nav>
        <a href="index.php">Home</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="cart.php">Cart</a>
            <?php if($_SESSION['user_role'] == 'admin'): ?>
                <a href="admin/dashboard.php">Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-danger" style="margin-left: 10px;">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary">Login</a>
        <?php endif; ?>
    </nav>
</header>

<div class="hero">
    <h1>Your Health, Reimagined</h1>
    <p>Experience the future of pharmacy with our advanced premium selection of medicines delivered to your doorstep.</p>
    <a href="#shop" class="btn btn-primary" style="padding: 15px 30px; font-size: 1.1rem;">Shop Now</a>
</div>

<div class="container" id="shop">
    <?php if(isset($message)) echo "<p style='color:green; text-align:center; margin-top:10px;'>$message</p>"; ?>

    <div class="products-grid">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM medicines");
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
        ?>
            <div class="product-card">
                <img src="<?php echo $row['image']; ?>" alt="Medicine" class="product-img">
                <div class="product-info">
                    <h3><?php echo $row['name']; ?></h3>
                    <p style="color:#666; font-size:14px; margin: 5px 0;"><?php echo $row['description']; ?></p>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
                        <span class="price">$<?php echo $row['price']; ?></span>
                        
                        <?php if($row['stock'] > 0): ?>
                            <form method="POST">
                                <input type="hidden" name="medicine_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <span style="color:red; font-weight:500;">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<p style='text-align:center; width:100%;'>No medicines available.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
