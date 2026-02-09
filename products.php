<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>
<?php include "includes/navigation.php"; ?>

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
                    <td><a class='btn btn-primary' href='add_to_cart.php?p_id=$product_id'>Add to Cart</a></td>
                </tr>";
        }
        ?>
    </tbody>
</table>

<?php include "includes/footer.php"; ?>