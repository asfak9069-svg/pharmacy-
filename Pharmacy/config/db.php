<?php
$conn = mysqli_connect("localhost", "root", "", "pharmacy");
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
