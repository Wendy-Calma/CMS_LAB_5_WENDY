<?php
if (isset($_GET['o_id'])) {
    $the_order_id = mysqli_real_escape_string($connection, $_GET['o_id']);

    $query = "SELECT orders.*, users.user_firstname, users.user_lastname, users.user_email ";
    $query .= "FROM orders ";
    $query .= "JOIN users ON orders.user_id = users.user_id ";
    $query .= "WHERE orders.order_id = $the_order_id";
    
    $order_query = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($order_query);

    $customer = $row['user_firstname'] . " " . $row['user_lastname'];
    $email = $row['user_email'];
    $total = $row['total_amount'];
    $date = $row['order_date'];
}
?>

<div class="well">
    <h3>Order Detail: #<?php echo $the_order_id; ?></h3>
    <p><strong>Customer:</strong> <?php echo $customer; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Date Placed:</strong> <?php echo $date; ?></p>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price at Sale</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT order_items.*, products.name ";
        $query .= "FROM order_items ";
        $query .= "JOIN products ON order_items.product_id = products.product_id ";
        $query .= "WHERE order_items.order_id = $the_order_id";
        
        $fetch_items = mysqli_query($connection, $query);

        while ($item = mysqli_fetch_assoc($fetch_items)) {
            $product_name = $item['name'];
            $qty = $item['quantity'];
            $price = $item['price'];
            $subtotal = $qty * $price;

            echo "<tr>";
            echo "<td>$product_name</td>";
            echo "<td>$qty</td>";
            echo "<td>PHP $price</td>";
            echo "<td>PHP $subtotal</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<div class="pull-right">
    <h3>Total Amount: PHP <?php echo $total; ?></h3>
    <a href="orders.php" class="btn btn-primary">Back to All Orders</a>
</div>