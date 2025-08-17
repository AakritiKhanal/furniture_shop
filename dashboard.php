<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header('Location: login.php');
    exit;
}

// ✅ Fetch seller profile
$fetch_profile = null;
$select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
$select_profile->execute([$seller_id]);
if ($select_profile->rowCount() > 0) {
    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
} else {
    $fetch_profile = ['name' => 'Seller'];
}

// 🟢 Fetch stats
$number_of_orders = $conn->query("SELECT * FROM `orders` WHERE seller_id='$seller_id'")->rowCount();
$number_of_inprogress = $conn->query("SELECT * FROM `orders` WHERE seller_id='$seller_id' AND status='in progress'")->rowCount();
$number_of_canceled = $conn->query("SELECT * FROM `orders` WHERE seller_id='$seller_id' AND status='canceled'")->rowCount();
$number_of_delivered = $conn->query("SELECT * FROM `orders` WHERE seller_id='$seller_id' AND status='delivered'")->rowCount();
$number_of_products = $conn->query("SELECT * FROM `products` WHERE seller_id='$seller_id'")->rowCount();
$number_of_active_products = $conn->query("SELECT * FROM `products` WHERE seller_id='$seller_id' AND status='active'")->rowCount();
$number_of_deactive_products = $conn->query("SELECT * FROM `products` WHERE seller_id='$seller_id' AND status='deactive'")->rowCount();
$number_of_users = $conn->query("SELECT * FROM `users`")->rowCount();
$number_of_msg = $conn->query("SELECT * FROM `message`")->rowCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="main-container">
    <?php include '../components/admin_header.php'; ?>

    <section class="dashboard">
        <div class="heading">
            <h1>dashboard</h1>
        </div>

        <!-- Existing Stats -->
        <div class="box-container">
            <div class="box">
                <h3>welcome !</h3>
                <p><?= $fetch_profile['name']; ?></p>
                <a href="update.php" class="btn">update profile</a>
            </div>

            <div class="box">
                <h3><?= $number_of_msg; ?></h3>
                <p>unread messages</p>
                <a href="admin_message.php" class="btn">see message</a>
            </div>

            <div class="box">
                <h3><?= $number_of_products; ?></h3>
                <p>products added</p>
                <a href="add_products.php" class="btn">add Product</a>
            </div>

            <div class="box">
                <h3><?= $number_of_active_products; ?></h3>
                <p>total active products</p>
                <a href="view_product.php" class="btn">active Product</a>
            </div>

            <div class="box">
                <h3><?= $number_of_deactive_products; ?></h3>
                <p>total deactive products</p>
                <a href="view_product.php" class="btn">deactive Product</a>
            </div>

            <div class="box">
                <h3><?= $number_of_users; ?></h3>
                <p>users account</p>
                <a href="user_account.php" class="btn">see users</a>
            </div>

            <div class="box">
                <h3><?= $number_of_orders; ?></h3>
                <p>total orders placed</p>
                <a href="admin_order.php" class="btn">total orders</a>
            </div>

            <div class="box">
                <h3><?= $number_of_inprogress; ?></h3>
                <p>total confirm orders</p>
                <a href="admin_confirmed_orders.php" class="btn">confirm orders</a>
            </div>

            <div class="box">
                <h3><?= $number_of_canceled; ?></h3>
                <p>total canceled orders</p>
                <a href="admin_canceled_orders.php" class="btn">canceled orders</a>
            </div>
        </div>

        <!-- 📊 Charts Section -->
        <div style="width: 90%; margin: 40px auto;">
            <canvas id="lineChart"></canvas>
        </div>
        <div style="width: 45%; float: left;">
            <canvas id="pieChart"></canvas>
        </div>
        <div style="width: 45%; float: right;">
            <canvas id="barChart"></canvas>
        </div>

    </section>
</div>

<script>
    // PHP data into JS
    const orderStats = {
        total: <?= $number_of_orders; ?>,
        inProgress: <?= $number_of_inprogress; ?>,
        canceled: <?= $number_of_canceled; ?>,
        delivered: <?= $number_of_delivered; ?>
    };

    const productStats = {
        total: <?= $number_of_products; ?>,
        active: <?= $number_of_active_products; ?>,
        deactive: <?= $number_of_deactive_products; ?>
    };

    // 📈 Line Chart (Orders Overview)
    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels: ['Total Orders', 'In Progress', 'Canceled', 'Delivered'],
            datasets: [{
                label: 'Orders Status',
                data: [orderStats.total, orderStats.inProgress, orderStats.canceled, orderStats.delivered],
                borderColor: '#4bc0c0',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.3
            }]
        }
    });

    // 🥧 Pie Chart (Products Status)
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: ['Active Products', 'Deactive Products'],
            datasets: [{
                label: 'Products Status',
                data: [productStats.active, productStats.deactive],
                backgroundColor: ['#36a2eb', '#ff6384']
            }]
        }
    });

    // 📊 Bar Chart (Orders vs Products)
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: ['Total Orders', 'Total Products', 'Users'],
            datasets: [{
                label: 'Counts',
                data: [orderStats.total, productStats.total, <?= $number_of_users; ?>],
                backgroundColor: ['#ff9f40', '#4bc0c0', '#9966ff']
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
</body>
</html>
