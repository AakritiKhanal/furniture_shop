<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    header('Location: login.php');
    exit;
}

include 'wishlists.php';
$wishlist = new Wishlist($conn, $user_id);

if (isset($_POST['delete_item'])) {
    $wishlist_id = filter_var($_POST['wishlist_id'], FILTER_SANITIZE_STRING);

    if ($wishlist->deleteItem($wishlist_id)) {
        $success_msg[] = 'Item removed from wishlist';
    } else {
        $warning_msg[] = 'Item already removed';
    }
}

$wishlist_items = $wishlist->getWishlistItems();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Wishlist Page</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>

<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>My Wishlist</h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem,
            incidunt dicta facilis voluptates, explicabo harum cumque magni commodi omnis ipsam ea et minus nostrum suscipit?
        </p>
        <span><a href="home.php">Home</a><i class="bx bx-right-arrow-alt"></i> My Wishlist</span>
    </div>
</div>

<div class="products">
    <div class="heading">
        <h1>My Wishlist</h1>
    </div>

    <div class="box-container">
        <?php 
        $grand_total = 0;

        if (count($wishlist_items) > 0) {
            foreach ($wishlist_items as $fetch_wishlist) {

                $fetch_products = $wishlist->getProductById($fetch_wishlist['product_id']);

                if ($fetch_products) {
        ?>
            <form action="" method="post" class="box <?= ($fetch_products['stock'] == 0) ? 'disabled' : ''; ?>">
                <input type="hidden" name="wishlist_id" value="<?= htmlspecialchars($fetch_wishlist['id']); ?>">

                <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image']); ?>" alt="" class="image">

                <?php if ($fetch_products['stock'] > 9) { ?>
                    <span class="stock" style="color:green;">In Stock</span>
                <?php } elseif ($fetch_products['stock'] == 0) { ?>
                    <span class="stock" style="color:red;">Out of Stock</span>
                <?php } else { ?>
                    <span class="stock" style="color:green;">Hurry, only <?= htmlspecialchars($fetch_products['stock']); ?> left</span>
                <?php } ?> 

                <div class="content">
                    <img src="images/image/shape-19.png" class="shape">
                    <div class="button">
                        <div><h3><?= htmlspecialchars($fetch_products['name']); ?></h3></div>
                        <div>
                            <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                            <a href="view_page.php?pid=<?= htmlspecialchars($fetch_products['id']); ?>" class="bx bxs-show"></a>
                            <button type="submit" name="delete_item" onclick="return confirm('Remove from wishlist?');"><i class="bx bx-x"></i></button>
                        </div>
                    </div>
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_products['id']); ?>">
                    <div class="flex">
                        <p class="price">price Rs<?= htmlspecialchars($fetch_products['price']); ?>/-</p>
                    </div>
                
                <div class="flex">
                    <input type="hidden" name="qty" required min="1" value="1" max="99" maxlength="2" class="qty">
                    <a href="checkout.php?get_id=<?= htmlspecialchars($fetch_products['id']); ?>" class="btn">buy now</a>
                </div>
                </div>
            </form>
        <?php
            $grand_total += $fetch_products['price'];
                }
            }
        } else {
            echo '<div class="empty"><p>No products added yet!</p></div>';
        }
        ?>
    </div>
</div>

<?php include 'components/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>

</body>
</html>
