<?php
include 'config/db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Calculate Total
$total = 0;
$query = "SELECT cart.quantity, medicines.price 
          FROM cart 
          JOIN medicines ON cart.medicine_id = medicines.id 
          WHERE cart.user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $total += $row['price'] * $row['quantity'];
    }
    
    // Create Order
    $sql = "INSERT INTO orders (user_id, total) VALUES ('$user_id', '$total')";
    if(mysqli_query($conn, $sql)){
        $order_id = mysqli_insert_id($conn);
        
        // Clear Cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");
        
        // Redirect to Bill
        header("Location: bill.php?order_id=$order_id");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php"); // Cart empty
}
?>
