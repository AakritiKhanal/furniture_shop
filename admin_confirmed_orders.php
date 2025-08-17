<?php
include '../components/connect.php';

if (!isset($_COOKIE['seller_id'])) {
    header('Location: login.php');
    exit;
}

$seller_id = $_COOKIE['seller_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirmed Orders</title>
    <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <section class="order-container">
            <div class="heading">
                <h1>Confirmed Orders (In Progress)</h1>
            </div>
            <div class="box-container">
                <?php
                $select_order = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ? AND status = 'in progress'");
                $select_order->execute([$seller_id]);
                if ($select_order->rowCount() > 0) {
                    while ($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <div class="box">
                            <div class="status" style="color:limegreen"><?= $fetch_order['status']; ?></div>
                            <div class="details">
                                <p>User Name: <span><?= $fetch_order['name']; ?></span></p>
                                <p>User ID: <span><?= $fetch_order['user_id']; ?></span></p>
                                <p>Placed On: <span><?= $fetch_order['date']; ?></span></p>
                                <p>Number: <span><?= $fetch_order['number']; ?></span></p>
                                <p>Email: <span><?= $fetch_order['email']; ?></span></p>
                                <p>Total Price: <span><?= $fetch_order['price']; ?></span></p>
                                <p>Method: <span><?= $fetch_order['method']; ?></span></p>
                                <p>Address: <span><?= $fetch_order['address']; ?></span></p>
                                <p>Payment Status: <span><?= $fetch_order['payment_status']; ?></span></p>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="empty"><p>No confirmed orders!</p></div>';
                }
                ?>
            </div>
        </section>
    </div>
</body>
</html>
