<?php
session_start();
include "includes/db.php";

if(isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user_id']; // Assumes user is logged in
    $total = $_POST['total_amount'];

    // 1. Create Order
    $query = "INSERT INTO orders(user_id, total_amount, status) VALUES($user_id, $total, 'completed')";
    mysqli_query($connection, $query);
    $order_id = mysqli_insert_id($connection);

    // 2. Add Order Items
    foreach($_SESSION['cart'] as $p_id => $qty) {
        $price_query = "SELECT price FROM products WHERE product_id = $p_id";
        $res = mysqli_query($connection, $price_query);
        $row = mysqli_fetch_assoc($res);
        $price = $row['price'];

        $item_query = "INSERT INTO order_items(order_id, product_id, quantity, price) VALUES($order_id, $p_id, $qty, $price)";
        mysqli_query($connection, $item_query);
    }

    // 3. Mailtrap Email Sending (using cURL)
    $api_url = 'https://send.api.mailtrap.io/api/send';
    $api_token = 'YOUR_MAILTRAP_TOKEN';

    $email_data = [
        "from" => ["email" => "sales@auf-cms.edu.ph", "name" => "AUF CMS Store"],
        "to" => [["email" => $_SESSION['user_email']]],
        "subject" => "Order Confirmation #$order_id",
        "html" => "<h3>Order Summary</h3><p>Thank you for shopping! Order ID: $order_id. Total: ₱$total</p>"
    ];

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $api_token, 'Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($email_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);

    // Clear Cart
    unset($_SESSION['cart']);
    echo "Order Successful!";
}
?>