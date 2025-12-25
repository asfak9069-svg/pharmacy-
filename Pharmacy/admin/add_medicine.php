<?php
include '../config/db.php';
session_start();

if($_SESSION['user_role'] != 'admin'){ header("Location: ../login.php"); exit(); }

if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Image Upload Logic
    $image = "assets/images/default.jpg"; // Default fallback
    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != ""){
        $filename = time() . "_" . basename($_FILES["image"]["name"]); // Unique name
        $target_dir = "../assets/images/";
        $target_file = $target_dir . $filename;
        
        // Create dir if not exists (redundant safety)
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image = "assets/images/" . $filename;
        }
    }
    
    $sql = "INSERT INTO medicines (name, price, stock, image, description) VALUES ('$name', '$price', '$stock', '$image', '$desc')";
    if(mysqli_query($conn, $sql)){
        header("Location: dashboard.php");
    } else {
        $error = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Medicine - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <a href="dashboard.php" class="logo">⚙️ Admin</a>
    <nav>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </nav>
</header>

<div class="container">
    <div class="form-container">
        <h2>Add New Medicine</h2>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Medicine Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" class="form-control" required accept="image/*">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" name="add" class="btn btn-primary" style="width:100%;">Add Medicine</button>
        </form>
    </div>
</div>

</body>
</html>
