<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>
<?php include "includes/navigation.php"; ?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-lg-12">
            <h1 class="display-4 fw-bold text-primary">Our Products</h1>
            <p class="lead">Browse our latest collection.</p>
            <hr class="border-primary border-2 opacity-50">
        </div>
    </div>

    <div class="row g-4">
        <?php 
        $query = "SELECT * FROM products WHERE status = 'available'";
        $select_products = mysqli_query($connection, $query);
        
        while($row = mysqli_fetch_assoc($select_products)) {
            $p_id = $row['product_id'];
            $p_name = $row['name'];
            $p_price = $row['price'];
            $p_stock = $row['stock_quantity'];
            $p_desc = substr($row['description'], 0, 100) . "...";
        ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title fw-bold text-dark"><?php echo $p_name; ?></h5>
                            <span class="badge bg-success-subtle text-success">₱<?php echo $p_price; ?></span>
                        </div>
                        <p class="card-text text-muted mt-2"><?php echo $p_desc; ?></p>
                        <p class="small text-secondary">Stock: <span class="fw-bold"><?php echo $p_stock; ?></span></p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="cart.php?add=<?php echo $p_id; ?>" class="btn btn-primary w-100 rounded-pill">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>