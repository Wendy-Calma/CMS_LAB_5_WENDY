<div class="table-responsive">
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $query = "SELECT * FROM products";
            $select_products = mysqli_query($connection, $query);

            while($row = mysqli_fetch_assoc($select_products)) {
                $p_id = $row['product_id'];
                $p_name = $row['name'];
                $p_price = $row['price'];
                $p_stock = $row['stock_quantity'];
                $p_status = $row['status'];

                echo "<tr>";
                echo "<td>$p_id</td>";
                echo "<td>$p_name</td>";
                echo "<td>₱$p_price</td>";
                echo "<td>$p_stock</td>";
                echo "<td>$p_status</td>";
                echo "<td><a href='products.php?source=edit_product&p_id={$p_id}' class='btn btn-info btn-sm'>Edit</a></td>";
                echo "<td><a onClick=\"javascript: return confirm('Delete this product?'); \" href='products.php?delete={$p_id}' class='btn btn-danger btn-sm'>Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php
if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $query = "DELETE FROM products WHERE product_id = {$delete_id}";
    $delete_query = mysqli_query($connection, $query);
    header("Location: products.php");
}
?>