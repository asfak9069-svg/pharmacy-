<?php
include '../config/db.php';
session_start();

if($_SESSION['user_role'] != 'admin'){ header("Location: ../login.php"); exit(); }

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM medicines WHERE id='$id'");
}

header("Location: dashboard.php");
?>
