<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>
<?php include "includes/navigation.php"; ?>

<div class="container mt-5">
    <h2 class="mb-4">Your Shopping Cart</h2>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $id => $quantity) {
                            $query = "SELECT * FROM products WHERE product_id = $id";
                            $result = mysqli_query($connection, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                $subtotal = $row['price'] * $quantity;
                                $total += $subtotal;
                                ?>
                                <tr>
                                    <td><?php echo $row['name']; ?></td>
                                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                                    <td><?php echo $quantity; ?></td>
                                    <td>₱<?php echo number_format($subtotal, 2); ?></td>
                                    <td><a href="cart.php?remove=<?php echo $id; ?>" class="btn btn-sm btn-outline-danger">Remove</a></td>
                                </tr>
                                <?php
                            }
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Your cart is empty.</td></tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total Amount:</th>
                        <th colspan="2" class="text-primary fs-5">₱<?php echo number_format($total, 2); ?></th>
                    </tr>
                </tfoot>
            </table>
            
            <?php if ($total > 0): ?>
                <div class="text-end mt-3">
                    <form action="checkout.php" method="POST">
                        <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                        <button type="submit" name="checkout" class="btn btn-success btn-lg px-5 rounded-pill">Proceed to Checkout</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>