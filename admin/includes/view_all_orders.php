<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total Amount</th>
            <th>Date</th>
            <th>Status</th>
            <th>View Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT orders.*, users.user_firstname, users.user_lastname ";
        $query .= "FROM orders ";
        $query .= "JOIN users ON orders.user_id = users.user_id ORDER BY orders.order_id DESC";
        
        $fetch_orders = mysqli_query($connection, $query);

        while ($Row = mysqli_fetch_assoc($fetch_orders)) {
            $order_id = $Row['order_id'];
            $customer = $Row['user_firstname'] . " " . $Row['user_lastname'];
            $total = $Row['total_amount'];
            $date = $Row['order_date'];
            $status = $Row['status'];

            echo "<tr>";
            echo "<td>$order_id</td>";
            echo "<td>$customer</td>";
            echo "<td>PHP $total</td>";
            echo "<td>$date</td>";
            echo "<td>$status</td>";
            echo "<td><a class='btn btn-info' href='orders.php?source=view_order&o_id=$order_id'>View Details</a></td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>