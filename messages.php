<?php
class Message {
    private $conn;
    private $user_id;

    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
    }

    public function getMessages() {
        $stmt = $this->conn->prepare("SELECT * FROM `message` WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$this->user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteMessage($message_id) {
        $stmt = $this->conn->prepare("SELECT * FROM `message` WHERE id = ? AND user_id = ?");
        $stmt->execute([$message_id, $this->user_id]);
        if ($stmt->rowCount() > 0) {
            $delete_stmt = $this->conn->prepare("DELETE FROM `message` WHERE id = ? AND user_id = ?");
            return $delete_stmt->execute([$message_id, $this->user_id]);
        }
        return false;
    }
}
