<?php
include 'components/connect.php';
include 'components/add_cart.php';

// Wishlist class
class Wishlist {
    private $conn;
    private $user_id;

    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
    }

    public function getItems() {
        $stmt = $this->conn->prepare("SELECT * FROM `wishlist` WHERE user_id=?");
        $stmt->execute([$this->user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProduct($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM `products` WHERE id=?");
        $stmt->execute([$product_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteItem($wishlist_id) {
        $stmt = $this->conn->prepare("SELECT * FROM `wishlist` WHERE id=? AND user_id=?");
        $stmt->execute([$wishlist_id, $this->user_id]);
        if($stmt->rowCount() > 0){
            $del = $this->conn->prepare("DELETE FROM `wishlist` WHERE id=? AND user_id=?");
            $del->execute([$wishlist_id, $this->user_id]);
            return true;
        }
        return false;
    }
}

// Get current user_id
if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    header('Location: login.php');
    exit;
}

$wishlist = new Wishlist($conn, $user_id);

// Handle deletion
if(isset($_POST['delete_item'])){
    $wishlist_id = filter_var($_POST['wishlist_id'], FILTER_SANITIZE_STRING);
    if($wishlist->deleteItem($wishlist_id)){
        $success_msg[] = 'Item removed from wishlist';
    } else {
        $warning_msg[] = 'Item already removed';
    }
}

// Fetch wishlist items
$items = $wishlist->getItems();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wishlist Page</title>
<link rel="stylesheet" type="text/css" href="css/user_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>My Wishlist</h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem,
           incidunt dicta facilis voluptates, explicabo harum cumque magni commodi omnis ipsam ea et minus nostrum suscipit?</p>
        <span><a href="home.php">Home</a><i class="bx bx-right-arrow-alt"></i> My Wishlist</span>
    </div>
</div>

<div class="products">
    <div class="heading">
        <h1>My Wishlist</h1>
    </div>

    <div class="box-container">
        <?php if(count($items) > 0): ?>
            <?php foreach($items as $item):
                $product = $wishlist->getProduct($item['product_id']);
                if(!$product) continue;
            ?>
            <form action="" method="post" class="box <?= ($product['stock']==0)?'disabled':''; ?>">
                <input type="hidden" name="wishlist_id" value="<?= $item['id']; ?>">

                <img src="uploaded_files/<?= $product['image']; ?>" alt="" class="image">

                <?php if($product['stock'] > 9): ?>
                    <span class="stock" style="color:green;">In Stock</span>
                <?php elseif($product['stock']==0): ?>
                    <span class="stock" style="color:red;">Out of Stock</span>
                <?php else: ?>
                    <span class="stock" style="color:orange;">Hurry, only <?= $product['stock']; ?> left</span>
                <?php endif; ?>

                <div class="content">
                    <img src="images/image/shape-19.png" class="shape">
                    <div class="button">
                        <div><h3><?= $product['name']; ?></h3></div>
                        <div>
                            <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                            <a href="view_page.php?pid=<?= $product['id']; ?>" class="bx bxs-show"></a>
                            <button type="submit" name="delete_item" onclick="return confirm('Remove from wishlist?');"><i class="bx bx-x"></i></button>
                        </div>
                    </div>
                    <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                    <div class="flex">
                        <p class="price">Price Rs <?= $product['price']; ?>/-</p>
                    </div>
                    <div class="flex">
                        <input type="hidden" name="qty" value="1" class="qty">
                        <a href="checkout.php?get_id=<?= $product['id']; ?>" class="btn">Buy Now</a>
                    </div>
                </div>
            </form>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty"><p>No products added yet!</p></div>
        <?php endif; ?>
    </div>
</div>

<?php include 'components/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>

</body>
</html>
