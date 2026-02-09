<div class="col-md-4">

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Blog Search</h5>
            <form action="search.php" method="POST">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search...">
                    <button class="btn btn-primary" type="submit" name="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if(!isset($_SESSION['user_role'])): ?>
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Login</h5>
            <form action="includes/login.php" method="POST">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
                    </div>
                </div>
                <button class="btn btn-primary w-100 fw-bold" type="submit" name="login">
                    Login
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Blog Categories</h5>
            <div class="row">
                <div class="col-lg-12">
                    <ul class="list-unstyled mb-0">
                        <?php
                        $query = "SELECT * FROM categories LIMIT 7";
                        $fetch_data = mysqli_query($connection, $query);
                        while ($Row = mysqli_fetch_assoc($fetch_data)) {
                            $cat_title = $Row['cat_title'];
                            $cat_id = $Row['cat_id'];
                            echo "<li><a href='category.php?category=$cat_id' class='text-decoration-none text-secondary d-block py-1 border-bottom-hover'><i class='bi bi-tag-fill me-2 text-primary'></i>$cat_title</a></li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php include "widget.php"; ?>

</div>