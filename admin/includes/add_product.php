<?php
if (isset($_POST['add_product'])) {
    $product_name = $_POST['name'];
    $product_desc = $_POST['description'];
    $product_price = $_POST['price'];
    $product_quantity = $_POST['stock_quantity'];

    // Add new product
    $query = "INSERT INTO products(name, description, price, stock_quantity) ";
    $query .= "VALUES('{$product_name}', '{$product_desc}', '{$product_price}', '{$product_quantity}')";

    $create_product_query = mysqli_query($connection, $query);
    if (!$create_product_query) {
        die("Query Failed: " . mysqli_error($connection));
    }

    echo "Product Created " . "<a href='products.php'>View Products</a>";
}

?>

<form action="" method="post">

    <div class="form-group">
        <label for="name">Product Name</label>
        <input type="text" class="form-control" name="name">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <input type="text" class="form-control" name="description">
    </div>

    <div class="form-group">
        <label for="price">Price</label>
        <input type="text" class="form-control" name="price">
    </div>

    <div class="form-group">
        <label for="stock_quantity">Stock</label>
        <input type="text" class="form-control" name="stock_quantity">
    </div>

    <div class="form-group">
        <input type="submit" class="btn btn-primary" name="add_product" value="Add Product">
    </div>
</form>