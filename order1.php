<?php
class Order {
    private $conn;
    private $user_id;

    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
    }

    // Get all orders of this user ordered by date descending
    public function getOrders() {
        $stmt = $this->conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY date DESC");
        $stmt->execute([$this->user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get product details by product ID
    public function getProductById($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM `products` WHERE id = ?");
        $stmt->execute([$product_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
