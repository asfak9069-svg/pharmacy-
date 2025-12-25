<?php
include '../config/db.php';
session_start();

if($_SESSION['user_role'] != 'admin'){ header("Location: ../login.php"); exit(); }

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM medicines WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $image = $row['image']; // Keep old image by default
    
    // Image Upload Logic
    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != ""){
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_dir = "../assets/images/";
        $target_file = $target_dir . $filename;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image = "assets/images/" . $filename;
        }
    }
    
    $sql = "UPDATE medicines SET name='$name', price='$price', stock='$stock', image='$image', description='$desc' WHERE id='$id'";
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
    <title>Edit Medicine</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <a href="dashboard.php" class="logo">⚙️ Admin</a>
    <nav><a href="dashboard.php" class="btn btn-secondary">Back</a></nav>
</header>

<div class="container">
    <div class="form-container">
        <h2>Edit Medicine</h2>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Medicine Name</label>
                <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" value="<?php echo $row['stock']; ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Change Image (Optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <p style="font-size:12px; margin-top:5px;">Current: <?php echo basename($row['image']); ?></p>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>
            </div>
            <button type="submit" name="update" class="btn btn-primary" style="width:100%;">Update Medicine</button>
        </form>
    </div>
</div>

</body>
</html>
