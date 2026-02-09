<?php
if(isset($_POST['create_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $query = "INSERT INTO products(name, price, stock_quantity, description, status) ";
    $query .= "VALUES('{$name}', {$price}, {$stock}, '{$description}', '{$status}') ";
    
    $create_product_query = mysqli_query($connection, $query);
    echo "<p class='alert alert-success'>Product Created. <a href='products.php'>View All Products</a></p>";
}
?>

<form action="" method="post" class="card p-4 shadow-sm border-0">
    <div class="mb-3">
        <label for="name" class="form-label fw-bold">Product Name</label>
        <input type="text" class="form-control" name="name" required>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="price" class="form-label fw-bold">Price (₱)</label>
            <input type="number" step="0.01" class="form-control" name="price" required>
        </div>
        <div class="col">
            <label for="stock" class="form-label fw-bold">Stock Quantity</label>
            <input type="number" class="form-control" name="stock" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label fw-bold">Status</label>
        <select name="status" class="form-select">
            <option value="available">Available</option>
            <option value="out of stock">Out of Stock</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label fw-bold">Description</label>
        <textarea class="form-control" name="description" rows="5"></textarea>
    </div>
    <button type="submit" name="create_product" class="btn btn-primary">Publish Product</button>
</form>