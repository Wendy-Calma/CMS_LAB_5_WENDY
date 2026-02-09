<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
?>

<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>
<?php include "includes/navigation.php"; ?>

<?php
//Fetch order information
if (isset($_GET['order_id'])) {
    $the_order_id = mysqli_real_escape_string($connection, $_GET['order_id']);

    $query = "SELECT orders.*, users.user_firstname, users.user_lastname, users.user_email 
              FROM orders 
              JOIN users ON orders.user_id = users.user_id 
              WHERE orders.order_id = $the_order_id";
    
    $order_info_query = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($order_info_query);

    $customer_name = $row['user_firstname'] . " " . $row['user_lastname'];
    $customer_email = $row['user_email'];
    $order_total = $row['total_amount'];
    $order_date = $row['order_date'];
} else {
    header("Location: index.php");
}
?>

<!-- Order confirmation view -->
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2 class="text-success">Thank you for your order!</h2>
            <p>Order #<?php echo $the_order_id; ?> has been placed successfully.</p>
            
            <h4>Customer Information</h4>
            <p><strong>Name:</strong> <?php echo $customer_name; ?><br>
               <strong>Email:</strong> <?php echo $customer_email; ?></p>

            <h4>Order Summary</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $item_query = "SELECT order_items.*, products.name 
                                  FROM order_items 
                                  JOIN products ON order_items.product_id = products.product_id 
                                  WHERE order_items.order_id = $the_order_id";
                    $fetch_items = mysqli_query($connection, $item_query);
                    
                    $email_items_list = "";

                    while ($item_row = mysqli_fetch_assoc($fetch_items)) {
                        $p_name = $item_row['name'];
                        $qty = $item_row['quantity'];
                        $price = $item_row['price'];
                        $sub = $price * $qty;
                        
                        echo "<tr><td>$p_name</td><td>$qty</td><td>PHP $price</td><td>PHP $sub</td></tr>";
                        
                        $email_items_list .= "<li>$p_name (x$qty) - PHP $sub</li>";
                    }
                    ?>
                </tbody>
            </table>
            <h3>Total: PHP <?php echo $order_total; ?></h3>
        </div>
    </div>
</div>

<?php //Mailing service
require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'sandbox.smtp.mailtrap.io';
    $mail->SMTPAuth = true;
    $mail->Username = '865e7bdb72711a';
    $mail->Password = 'e586d24aa33533';
    $mail->Port = 2525;

    $mail->setFrom('sales@cms-blog.com', 'CMS Shop');
    $mail->addAddress($customer_email, $customer_name);

    $mail->isHTML(true);
    $mail->Subject = "Order Confirmation #$the_order_id";
    $mail->Body    = "
        <h1>Thanks for your order, $customer_name!</h1>
        <p>We received your order on $order_date.</p>
        <h3>Your Items:</h3>
        <ul>$email_items_list</ul>
        <p><strong>Total Amount: PHP $order_total</strong></p>
    ";

    $mail->send();
    echo "<div class='alert alert-info'>A confirmation email has been sent to $customer_email.</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Email could not be sent. Mailer Error: {$mail->ErrorInfo}</div>";
}
?>

<?php include "includes/footer.php"; ?>