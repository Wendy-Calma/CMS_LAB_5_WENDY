<?php
session_start();
include "includes/db.php";

// Handle Adding to Cart
if(isset($_GET['add'])) {
    $p_id = $_GET['add'];
    
    // Check if item exists in session, if not, set to 1
    if(isset($_SESSION['cart'][$p_id])) {
        $_SESSION['cart'][$p_id]++;
    } else {
        $_SESSION['cart'][$p_id] = 1;
    }
    header("Location: view_cart.php");
}

// Handle Removing from Cart
if(isset($_GET['remove'])) {
    $p_id = $_GET['remove'];
    unset($_SESSION['cart'][$p_id]);
    header("Location: view_cart.php");
}
?>