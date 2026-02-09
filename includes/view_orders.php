<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total Amount</th>
            <th>Date</th>
            <th>Status</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $query = "SELECT orders.*, users.user_firstname, users.user_lastname ";
        $query .= "FROM orders JOIN users ON orders.user_id = users.user_id ";
        $select_orders = mysqli_query($connection, $query);

        while($row = mysqli_fetch_assoc($select_orders)) {
            $order_id = $row['order_id'];
            $customer = $row['user_firstname'] . " " . $row['user_lastname'];
            $amount = $row['total_amount'];
            $date = $row['order_date'];
            $status = $row['status'];

            echo "<tr>";
            echo "<td>$order_id</td>";
            echo "<td>$customer</td>";
            echo "<td>₱$amount</td>";
            echo "<td>$date</td>";
            echo "<td><span class='badge bg-primary'>$status</span></td>";
            echo "<td><a href='order_details.php?id=$order_id' class='btn btn-sm btn-outline-secondary'>View Items</a></td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>