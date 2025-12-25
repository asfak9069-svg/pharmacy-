<?php
include 'config/db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Remove Item
if(isset($_GET['remove'])){
    $remove_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id='$remove_id'");
}

// Update Quantity
if(isset($_POST['update_qty'])){
    $cart_id = $_POST['cart_id'];
    $qty = $_POST['quantity'];
    mysqli_query($conn, "UPDATE cart SET quantity='$qty' WHERE id='$cart_id'");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Cart - Pharmacy</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">💊 Pharmacy</a>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<div class="container">
    <h2 class="page-title">Your Shopping Cart</h2>
    
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            $query = "SELECT cart.id, cart.quantity, medicines.name, medicines.price, medicines.image 
                      FROM cart 
                      JOIN medicines ON cart.medicine_id = medicines.id 
                      WHERE cart.user_id = '$user_id'";
            $result = mysqli_query($conn, $query);
            
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    $subtotal = $row['price'] * $row['quantity'];
                    $total += $subtotal;
            ?>
            <tr>
                <td>
                    <img src="<?php echo $row['image']; ?>" width="50" style="vertical-align:middle; margin-right:10px;">
                    <?php echo $row['name']; ?>
                </td>
                <td>$<?php echo $row['price']; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="cart_id" value="<?php echo $row['id']; ?>">
                        <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" min="1" style="width:50px;">
                        <button type="submit" name="update_qty" class="btn btn-secondary" style="padding:5px 10px;">Update</button>
                    </form>
                </td>
                <td>$<?php echo $subtotal; ?></td>
                <td>
                    <a href="cart.php?remove=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Remove item?')">Remove</a>
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>Your cart is empty</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <?php if($total > 0): ?>
    <div style="text-align:right; margin-top:20px;">
        <h3>Grand Total: $<?php echo $total; ?></h3>
        <a href="checkout.php" class="btn btn-primary" style="font-size:18px; margin-top:10px;">Proceed to Checkout</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
