<?php
include '../config/db.php';
session_start();

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <a href="dashboard.php" class="logo">⚙️ Admin Panel</a>
    <nav>
        <a href="../index.php">View Site</a>
        <a href="dashboard.php">Medicines</a>
        <a href="add_medicine.php">Add Medicine</a>
        <a href="orders.php">Orders</a>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </nav>
</header>

<div class="container">
    <h2 class="page-title">Manage Medicines</h2>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM medicines");
            while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td>$<?php echo $row['price']; ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td>
                    <a href="edit_medicine.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="padding:5px 10px; font-size:12px;">Edit</a>
                    <a href="delete_medicine.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" style="padding:5px 10px; font-size:12px;" onclick="return confirm('Delete this medicine?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
