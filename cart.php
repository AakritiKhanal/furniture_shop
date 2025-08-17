<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    header('Location: login.php');
    exit;
}

include 'Cart1.php';  // Include the Cart class file

$cart = new Cart($conn, $user_id);

// Update cart quantity
if (isset($_POST['update_cart'])) {
    $cart_id = filter_var($_POST['cart_id'], FILTER_SANITIZE_STRING);
    $qty = filter_var($_POST['qty'], FILTER_SANITIZE_STRING);

    if ($cart->updateQuantity($cart_id, $qty)) {
        $success_msg[] = 'Cart quantity updated successfully';
    }
}

// Delete item from cart
if (isset($_POST['delete_item'])) {
    $cart_id = filter_var($_POST['cart_id'], FILTER_SANITIZE_STRING);

    if ($cart->deleteItem($cart_id)) {
        $success_msg[] = 'Item removed from cart';
    } else {
        $warning_msg[] = 'Item already removed';
    }
}

// Empty cart
if (isset($_POST['empty_cart'])) {
    if ($cart->emptyCart()) {
        $success_msg[] = 'Empty cart successfully';
    } else {
        $warning_msg[] = 'Your cart is already empty';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cart Page</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>
<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Cart</h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem, incidunt dicta facilis voluptates...</p>
        <span><a href="home.php">Home</a><i class="bx bx-right-arrow-alt"></i>My Cart</span>
    </div>
</div>

<div class="products">
    <div class="heading"><h1>My Cart</h1></div>
    <div class="box-container">
        <?php
        $grand_total = 0;
        $cart_items = $cart->getCartItems();

        if (count($cart_items) > 0) {
            foreach ($cart_items as $fetch_cart) {
                $select_products = $conn->prepare("SELECT * FROM `products` WHERE id=?");
                $select_products->execute([$fetch_cart['product_id']]);

                if ($select_products->rowCount() > 0) {
                    $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <form action="" method="post" class="box <?= $fetch_products['stock'] == 0 ? 'disable' : '' ?>">
                        <input type="hidden" name="cart_id" value="<?= htmlspecialchars($fetch_cart['id']); ?>">

                        <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image']); ?>" alt="" class="image">

                        <?php if ($fetch_products['stock'] > 9) { ?>
                            <span class="stock" style="color:green;">In Stock</span>
                        <?php } elseif ($fetch_products['stock'] == 0) { ?>
                            <span class="stock" style="color:red;">Out of Stock</span>
                        <?php } else { ?>
                            <span class="stock" style="color:green;">Hurry, only <?= $fetch_products['stock']; ?> left</span>
                        <?php } ?>

                        <div class="content">
                            <img src="images/image/shape-19.png" class="shape" />
                            <h3 class="name"><?= htmlspecialchars($fetch_products['name']); ?></h3>

                            <div class="flex-btn">
                                <p class="price">Price: Rs <?= $fetch_products['price']; ?>/-</p>
                                <input type="number" name="qty" required min="1" max="99" value="<?= $fetch_cart['qty']; ?>" class="box qty" />
                                <button type="submit" name="update_cart" class="bx bxs-edit box"></button>
                            </div>

                            <div class="flex-btn">
                                <?php $sub_total = $fetch_cart['qty'] * $fetch_products['price']; ?>
                                <p class="sub-total">Sub Total: <span>Rs <?= $sub_total; ?></span></p>
                                <button type="submit" name="delete_item" onclick="return confirm('Remove from cart?');">
                                    <i class="bx bx-x"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php
                    $grand_total += $sub_total;
                }
            }
        } else {
            echo '<div class="empty"><p>No products added yet!</p></div>';
        }
        ?>
    </div>

    <?php if ($grand_total != 0) { ?>
        <div class="cart-total">
            <p>Total Amount Payable: <span>Rs <?= $grand_total; ?>/-</span></p>
            <div class="button">
                <form action="" method="post">
                    <button type="submit" name="empty_cart" class="btn" onclick="return confirm('Are you sure to empty your cart?');">Empty Cart</button>
                </form>
                <a href="checkout.php" class="btn">Proceed to Checkout</a>
            </div>
        </div>
    <?php } ?>
</div>

<?php include 'components/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>
</body>
</html>
