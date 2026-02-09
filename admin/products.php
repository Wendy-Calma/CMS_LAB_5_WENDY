<?php include "includes/admin_header.php"; ?>

<div id="wrapper">
    <?php include "includes/admin_navigation.php"; ?>

    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">
                        Product Management
                        <small>Admin Portal</small>
                    </h1>

                    <?php
                    $source = isset($_GET['source']) ? $_GET['source'] : '';

                    switch($source) {
                        case 'add_product':
                            include "includes/add_product.php";
                            break;
                        case 'edit_product':
                            include "includes/edit_product.php";
                            break;
                        default:
                            include "includes/view_all_products.php";
                            break;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/admin_footer.php"; ?>