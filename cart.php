<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>
<?php include "includes/navigation.php"; ?>

<?php
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_GET['add'])) {
    $product_id = mysqli_real_escape_string($connection, $_GET['add']);
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]--;
        if ($_SESSION['cart'][$product_id] < 1) {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit();
}
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Your Shopping Cart</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_amount = 0;
                    if (!empty($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $id => $quantity) {
                            $query = "SELECT * FROM products WHERE product_id = {$id}";
                            $result = mysqli_query($connection, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                $name = $row['name'];
                                $price = $row['price'];
                                $subtotal = $price * $quantity;
                                $total_amount += $subtotal;

                                echo "<tr>";
                                echo "<td>{$name}</td>";
                                echo "<td>PHP {$price}</td>";
                                echo "<td>{$quantity}</td>";
                                echo "<td>PHP {$subtotal}</td>";
                                echo "<td>
                                        <a class='btn btn-success btn-xs' href='cart.php?add={$id}'>+</a>
                                        <a class='btn btn-warning btn-xs' href='cart.php?remove={$id}'>-</a>
                                        <a class='btn btn-danger btn-xs' href='cart.php?delete={$id}'>Delete</a>
                                      </td>";
                                echo "</tr>";
                            }
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Your cart is empty</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <div class="pull-right">
                <h4>Total: PHP <?php echo $total_amount; ?></h4>
                <?php if ($total_amount > 0): ?>
                    <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>