<?php
include 'components/connect.php';
include 'components/add_to_wishlist.php';
include 'components/add_cart.php';

class ShopPage {
    private $conn;
    private $user_id;
    private $sort_order;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->user_id = isset($_COOKIE['user_id']) ? $_COOKIE['user_id'] : '';
        $this->sort_order = $this->handleSort();
    }

    private function handleSort() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sort'])) {
            if ($_POST['sort'] == "high_to_low") {
                return "ORDER BY price DESC";
            } elseif ($_POST['sort'] == "low_to_high") {
                return "ORDER BY price ASC";
            }
        }
        return ""; // default no sorting
    }

    public function getProducts() {
        $stmt = $this->conn->prepare("SELECT * FROM `products` WHERE status = ? {$this->sort_order}");
        $stmt->execute(['active']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function displayProducts() {
        $products = $this->getProducts();
        if (count($products) > 0) {
            foreach ($products as $p) {
                $this->renderProduct($p);
            }
        } else {
            echo '<div class="empty"><p>No products added yet!</p></div>';
        }
    }

    private function renderProduct($p) {
        ?>
        <form action="" method="post" class="box <?= ($p['stock'] == 0) ? 'disabled' : ''; ?>">
            <img src="uploaded_files/<?= $p['image']; ?>" class="image" alt="product">

            <?php if ($p['stock'] > 9): ?>
                <span class="stock" style="color:green;">In Stock</span>
            <?php elseif ($p['stock'] == 0): ?>
                <span class="stock" style="color:red;">Out of Stock</span>
            <?php else: ?>
                <span class="stock" style="color:orange;">Hurry, only <?= $p['stock']; ?> left!</span>
            <?php endif; ?>

            <div class="content">
                <img src="images/image/shape-19.png" alt="shape">

                <div class="button">
                    <div><h3 class="name"><?= htmlspecialchars($p['name']); ?></h3></div>
                    <div>
                        <button type="submit" name="add_to_cart" title="Add to Cart"><i class="bx bx-cart"></i></button>
                        <button type="submit" name="add_to_wishlist" title="Add to Wishlist"><i class="bx bx-heart"></i></button>
                        <a href="view_page.php?pid=<?= $p['id']; ?>" title="View Product" class="bx bxs-show"></a>
                    </div>
                </div>

                <p class="price">Price Rs. <?= $p['price']; ?></p>
                <input type="hidden" name="product_id" value="<?= $p['id']; ?>">

                <div class="flex-btn">
                    <a href="checkout.php?get_id=<?= $p['id']; ?>" class="btn">Buy Now</a>
                    <input type="number" name="qty" required min="1" value="1" max="<?= min(99, $p['stock']) ?>" class="qty box" maxlength="2">
                </div>
            </div>
        </form>
        <?php
    }
}

$shop = new ShopPage($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Shop Page</title>

    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Our Shop</h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem,
            incidunt dicta facilis voluptates, explicabo harum cumque magni commodi omnis ipsam ea et minus nostrum suscipit?
        </p>
        <span><a href="home.php">Home</a><i class="bx bx-right-arrow-alt"></i> Our Shop</span>
    </div>
</div>

<div class="products">
    
    <div class="heading">
        <h1>Our Latest Collection</h1>
    </div>

    <!-- Filter Buttons -->
    <div class="sort-options" style="margin:20px; text-align:center;">
        <form method="post" action="">
            <button type="submit" name="sort" value="low_to_high" class="btn">
                <i class="bx bx-sort-up"></i> Price: Low → High
            </button>

            <button type="submit" name="sort" value="high_to_low" class="btn">
                <i class="bx bx-sort-down"></i> Price: High → Low
            </button>
        </form>
    </div>

    <div class="box-container">
        <?php $shop->displayProducts(); ?>
    </div>
</div>

<?php include 'components/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>

</body>
</html>
