<?php
if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Panel</title>

    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
    <header class="header">
        <section class="flex">
            <a href="home.php" class="logo">
                <img src="images/image/logo.png" width="130px" alt="Logo">
            </a>

            <nav class="navbar">
                <a href="home.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="menu.php">Products</a>
                <a href="order.php">Order</a>
                <a href="contact.php">Contact Us</a>
            </nav>

            <form action="search_product.php" method="post" class="search-form">
                <input type="text" name="search_product" placeholder="Search product..." required maxlength="100">
                <button type="submit" class="bx bx-search-alt-2" id="search_product_btn"></button>
            </form>

            <div class="icons">
                <div class="bx bx-list-plus" id="menu-btn"></div>
                <div class="bx bx-search-alt-2" id="search-btn"></div>

                <?php
                // Count wishlist items
                $total_wishlist_items = 0;
                if (!empty($user_id)) {
                    $count_wishlist_item = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
                    $count_wishlist_item->execute([$user_id]);
                    $total_wishlist_items = $count_wishlist_item->rowCount();
                }
                ?>

                <a href="wishlist.php"><i class="bx bx-heart"></i><sup><?= $total_wishlist_items; ?></sup></a>

                <?php
                // Count cart items (sum of qty)
                $total_cart_items = 0;
                if (!empty($user_id)) {
                    $count_cart = $conn->prepare("SELECT SUM(qty) AS total_qty FROM `cart` WHERE user_id = ?");
                    $count_cart->execute([$user_id]);
                    $row = $count_cart->fetch(PDO::FETCH_ASSOC);
                    $total_cart_items = $row['total_qty'] ?? 0;
                }
                ?>

                <a href="cart.php"><i class="bx bx-cart"></i><sup><?= $total_cart_items; ?></sup></a>

                <div class="bx bxs-user" id="user-btn"></div>
            </div>

            <div class="profile">
                <?php
                $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                $select_profile->execute([$user_id]);

                if ($select_profile->rowCount() > 0) {
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                ?>
                    <img src="uploaded_files/<?= $fetch_profile['image']; ?>" alt="Profile Image">
                    <h3 style="margin-bottom: 1rem;"><?= $fetch_profile['name']; ?></h3>
                    <div class="flex-btn">
                        <a href="profile.php" class="btn">View Profile</a>
                        <a href="components/user_logout.php" onclick="return confirm('Logout from this website?');" class="btn">Logout</a>
                    </div>
                <?php
                } else {
                ?>
                    <h3 style="margin-bottom:1rem;">Please login or register</h3>
                    <div class="flex-btn">
                        <a href="login.php" class="btn">Login</a>
                        <a href="register.php" class="btn">Register</a>
                    </div>
                <?php } ?>
            </div>
        </section>
    </header>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="js/user_script.js"></script>
</body>
</html>
