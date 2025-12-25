<?php
include '../config/db.php';
session_start();

if($_SESSION['user_role'] != 'admin'){ header("Location: ../login.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Orders</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <a href="dashboard.php" class="logo">⚙️ Admin</a>
    <nav>
        <a href="dashboard.php">Medicines</a>
        <a href="orders.php" style="color:var(--primary);">Orders</a>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Customer Orders</h2>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Total Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT orders.id, orders.total, orders.order_date, users.name 
                      FROM orders 
                      JOIN users ON orders.user_id = users.id 
                      ORDER BY orders.order_date DESC";
            $result = mysqli_query($conn, $query);
            
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td>$<?php echo $row['total']; ?></td>
                <td><?php echo $row['order_date']; ?></td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No orders found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
