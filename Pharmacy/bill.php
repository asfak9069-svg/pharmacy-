<?php
include 'config/db.php';
session_start();

if(!isset($_GET['order_id'])){
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order_id'];
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id='$order_id' AND user_id='".$_SESSION['user_id']."'");
$order = mysqli_fetch_assoc($order_query);

if(!$order){
    echo "Order not found!";
    exit();
}

// Fetch User Info
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='".$_SESSION['user_id']."'");
$user = mysqli_fetch_assoc($user_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bill Receipt - Pharmacy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .bill-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        @media print {
            body * { visibility: hidden; }
            .bill-container, .bill-container * { visibility: visible; }
            .bill-container { position: absolute; left: 0; top: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="bill-container">
    <h1 style="text-align:center;">💊 MediCare Pharmacy</h1>
    <p style="text-align:center;">123 Health Street, Wellness City</p>
    <hr>
    
    <h3>Order Receipt</h3>
    <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
    <p><strong>Customer:</strong> <?php echo $user['name']; ?></p>
    <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
    
    <hr>
    
    <h2 style="text-align:right;">Total Paid: $<?php echo $order['total']; ?></h2>
    
    <hr>
    <p style="text-align:center; margin-top:20px;">Thank you for your purchase!</p>
    
    <div style="text-align:center; margin-top:30px;" class="no-print">
        <button onclick="window.print()" class="btn btn-primary">Print Bill</button>
        <a href="index.php" class="btn btn-secondary">Back to Store</a>
    </div>
</div>

</body>
</html>
