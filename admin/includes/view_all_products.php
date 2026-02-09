<?php
if (isset($_GET["delete"])) {
    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] == "Admin") {
            $product_id = mysqli_real_escape_string($connection, $_GET['delete']);
            $query = "DELETE FROM products WHERE product_id=$product_id";
            $delete_query = mysqli_query($connection, $query);
            header("Location: products.php");
            if (!$delete_query) {
                die("Query Failed: " . mysqli_error($connection));
            }
        }
    }
}
?>

<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM products";
        $fetch_posts_data = mysqli_query($connection, $query);
        while ($Row = mysqli_fetch_assoc($fetch_posts_data)) {

            $product_id = $Row['product_id'];
            $product_name = $Row['name'];
            $product_desc = $Row['description'];
            $product_price = $Row['price'];
            $product_quantity = $Row['stock_quantity'];
            $product_date = date('Y-m-d');;

            echo "<tr>
                    <td>$product_id</td>
                    <td>$product_name</td>
                    <td>$product_desc</td>
                    <td>PHP $product_price</td>
                    <td>$product_quantity</td>
                    <td>$product_date</td>
                    <td><a href='products.php?source=edit_product&product_id=$product_id'>Edit</a></td>
                    <td><a onClick=\"javascript: return confirm('Are you sure you want to delete'); \" href='products.php?delete=$product_id'>Delete</a></td>
                </tr>";
        }
        ?>
    </tbody>
</table>