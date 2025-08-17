<?php
class Cart {
    private $conn;
    private $user_id;

    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
    }

    public function addToCart($product_id, $qty = 1) {
        $messages = ['success' => [], 'warning' => []];

        if (empty($this->user_id)) {
            $messages['warning'][] = 'Please login first';
            return $messages;
        }

        $product_id = filter_var($product_id, FILTER_SANITIZE_STRING);
        $qty = filter_var($qty, FILTER_VALIDATE_INT);
        if ($qty === false || $qty < 1) $qty = 1;

        // Check if product exists
        $stmt = $this->conn->prepare("SELECT * FROM `products` WHERE id=? LIMIT 1");
        $stmt->execute([$product_id]);
        if ($stmt->rowCount() === 0) {
            $messages['warning'][] = 'Product not found';
            return $messages;
        }
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if already in cart
        $verify_cart = $this->conn->prepare("SELECT * FROM `cart` WHERE user_id=? AND product_id=?");
        $verify_cart->execute([$this->user_id, $product_id]);
        if ($verify_cart->rowCount() > 0) {
            $messages['warning'][] = 'Product already exists in your cart';
            return $messages;
        }

        // Check total cart items
        $count_cart = $this->conn->prepare("SELECT COUNT(*) FROM `cart` WHERE user_id=?");
        $count_cart->execute([$this->user_id]);
        if ($count_cart->fetchColumn() >= 20) {
            $messages['warning'][] = 'Your cart is full (limit: 20 items)';
            return $messages;
        }

        // Check stock
        if ($product['stock'] < $qty) {
            $messages['warning'][] = 'Not enough stock available';
            return $messages;
        }

        // Add to cart
        $id = unique_id();
        $insert = $this->conn->prepare("INSERT INTO `cart` (id, user_id, product_id, price, qty) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$id, $this->user_id, $product_id, $product['price'], $qty]);

        $messages['success'][] = 'Product added to your cart successfully';
        return $messages;
    }
}

// Usage:
if (isset($_POST['add_to_cart'])) {
    $user_id = $_COOKIE['user_id'] ?? '';
    $cart = new Cart($conn, $user_id);
    $qty = $_POST['qty'] ?? 1;
    $messages = $cart->addToCart($_POST['product_id'], $qty);

    // You can now display $messages['success'] and $messages['warning']
}
?>
