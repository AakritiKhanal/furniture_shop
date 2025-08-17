<?php
include 'components/connect.php';

if (!isset($_COOKIE['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_COOKIE['user_id'];

include 'messages.php';
$messageObj = new Message($conn, $user_id);

if (isset($_POST['delete_message'])) {
    $message_id = filter_var($_POST['message_id'], FILTER_SANITIZE_STRING);

    if ($messageObj->deleteMessage($message_id)) {
        $success_msg[] = 'Message deleted successfully!';
    } else {
        $warning_msg[] = 'Message not found or already deleted.';
    }
}

$messages = $messageObj->getMessages();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>User Messages</title>
    <link rel="stylesheet" href="css/user_style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>
<body>
<?php include 'components/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Your Messages</h1>
        <p>Below are the messages you have submitted. You can view or delete them anytime.</p>
        <span><a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>messages</span>
    </div>
</div>

<section class="user-messages">
    <div class="heading">
        <h1>Message List</h1>
    </div>

    <div class="box-container">
        <?php if (count($messages) > 0): ?>
            <?php foreach ($messages as $msg): ?>
                <div class="box">
                    <p><strong>Subject:</strong> <?= htmlspecialchars($msg['subject']); ?></p>
                    <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($msg['message'])); ?></p>

                    <form method="post" onsubmit="return confirm('Delete this message?');">
                        <input type="hidden" name="message_id" value="<?= $msg['id']; ?>" />
                        <input type="submit" name="delete_message" value="Delete" class="btn" />
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty">You have not submitted any messages yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'components/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>
</body>
</html>
