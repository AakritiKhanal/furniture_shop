<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
    header('location:login.php');
    exit;
}

include 'order1.php';

$orderObj = new Order($conn, $user_id);
$orders = $orderObj->getOrders();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Order Page</title>

    <link rel="stylesheet" type="text/css" href="css/user_style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>
<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Order</h1>
        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Exercitationem,<br>
        incidunt dicta facilis voluptates, explicabo harum cumque magni commodi omnis ipsam ea et minus nostrum suscipit?</p>
        <span><a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>order</span>
    </div>
</div>

<div class="orders">
    <div class="heading">
        <h1>My Orders</h1>
    </div>
    <div class="box-container">
        <?php
        if (count($orders) > 0) {
            foreach ($orders as $fetch_order) {
                $product_id = $fetch_order['product_id'];
                $fetch_products = $orderObj->getProductById($product_id);

                if ($fetch_products) {
                    ?>
                    <div class="box" <?php if ($fetch_order['status'] == 'canceled') {
                        echo 'style="border:2px solid red"';
                    } ?>>
                        <a href="view_order.php?get_id=<?= $fetch_order['id']; ?>">
                            <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image']); ?>" class="image" alt="<?= htmlspecialchars($fetch_products['name']); ?>">
                            <p class="date"><i class="bx bxs-calender-alt"></i><?= htmlspecialchars($fetch_order['date']); ?></p>

                            <div class="content">
                                <img src="images/image/shape-19.png" class="shap" alt="shape">

                                <div class="row">
                                    <h3 class="name"><?= htmlspecialchars($fetch_products['name']); ?></h3>
                                    <p class="price">Price : Rs<?= htmlspecialchars($fetch_products['price']); ?>/-</p>
                                    <p class="status" style="color:<?php
                                        if ($fetch_order['status'] == 'delivered') {
                                            echo "green";
                                        } elseif ($fetch_order['status'] == 'canceled') {
                                            echo "red";
                                        } else {
                                            echo "orange";
                                        }
                                    ?>">
                                        <?= htmlspecialchars($fetch_order['status']); ?>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php
                }
            }
        } else {
            echo '<p class="empty">No orders placed yet.</p>';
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
