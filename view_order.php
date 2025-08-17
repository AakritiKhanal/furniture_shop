
<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}
if(isset($_GET['get_id'])){
    $get_id = $_GET['get_id'];
}else{
    $get_id ='';
    header('location:order.php');
}
if(isset($_POST['cancel'])){
    $update_order = $conn->prepare("UPDATE `orders` SET status=? WHERE iD=?");
    $update_order->execute(['canceled', $get_id]);

    header('location:order.php');

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>order detail Page</title>

    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 <!-- Optional -->
</head>
<body>
<?php include 'components/user_header.php'; ?>
<div class="banner">
    
    <div class="detail">
        
        <h1>order details</h1>
        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Exercitationem,<br>
     incidunt dicta facilis voluptates, explicabo harum cumque magni commodi omnis ipsam ea et minus nostrum suscipit?</p>
        <span><a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>order detail</span>
</div>
</div>
 <div class="order-detail">
    <div class="heading">
        <h1>my order details</h1>
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptatum nobis id magnam, nemo est delectus neque dolorum omnis, impedit magni dolore reprehenderit porro quae illum.</p>

    </div>
    <div class="box-container">
        <?php
          $grand_total = 0;
          $select_order = $conn->prepare("SELECT * FROM `orders` WHERE id=? LIMIT 1 ");
          $select_order->execute([$get_id]);

          if($select_order->rowCount() >0){
            while($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)){
                $select_product = $conn->prepare("SELECT * FROM `products` WHERE id=? LIMIT 1");
                $select_product->execute([$fetch_order['product_id']]);
                if($select_product->rowCount() > 0){
                    while($fetch_product= $select_product->fetch(PDO::FETCH_ASSOC)){
                        $sub_total = ($fetch_order['price']* $fetch_order['qty']);
                        $grand_total += $sub_total;
                        ?>
                       <div class="box">
    <div class="col">
        <p class="title"><i class="bx bxs-container-alt"></i> <?= $fetch_order['date']; ?></p>
        <img src="uploaded_files/<?= $fetch_product['image']; ?>" class="image">
        <p class="price">Rs<?= $fetch_product['price']; ?></p>
        <h3 class="name"><?= $fetch_product['name']; ?></h3>
        <p class="grand-total">total amount payable: <span>Rs<?= $grand_total; ?>/-</span></p>
    </div>

    <div class="col">
        <p class="title">Billing Address</p>
        <p class="user"><i class="bi bi-person-bounding-box"></i> <?= $fetch_order['name']; ?></p>
        <p class="user"><i class="bi bi-phone"></i> <?= $fetch_order['number']; ?></p>
        <p class="user"><i class="bi bi-envelope"></i> <?= $fetch_order['email']; ?></p>
        <p class="user"><i class="bi bi-pin-map-fill"></i> <?= $fetch_order['address']; ?></p>

        <p class="status" style="color:<?php 
            if ($fetch_order['status'] == 'delivered') {
                echo "green";
            } elseif ($fetch_order['status'] == 'canceled') {
                echo "red";
            } else {
                echo "orange";
            } 
        ?>">
            <?= $fetch_order['status']; ?>
        </p>

        <?php if ($fetch_order['status'] == 'canceled') { ?>
            <a href="checkout.php?get_id=<?= $fetch_product['id']; ?>" class="btn">Order Again</a>
        <?php } else { ?>
            <form action="" method="post">
                <button type="submit" name="cancel" class="btn" onclick="return confirm('Do you want to cancel this product?');">Cancel</button>
            </form>
        <?php } ?>
    </div>
</div>

                        <?php
                    }
                    }
                }
            }else{
                echo '<p class="empty">no orders placed yet.</p>';
            }
          
        ?>
    </div>

 </div>


<?php include 'components/footer.php';

?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>







 
 
</body>
</html>