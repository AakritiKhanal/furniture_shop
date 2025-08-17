<?php
include '../components/connect.php';

if (isset($_POST['submit'])) {
    // Sanitize and validate email
    $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';

    // Sanitize and hash password (SHA1 used here but not recommended for production)
    $pass = isset($_POST['pass']) ? sha1($_POST['pass']) : '';

    // Check credentials
    $select_seller = $conn->prepare("SELECT * FROM sellers WHERE email = ? AND password = ?");
    $select_seller->execute([$email, $pass]);
    $row = $select_seller->fetch(PDO::FETCH_ASSOC);

    if ($select_seller->rowCount() > 0) {
        // Login success: set cookie for 30 days
        setcookie('seller_id', $row['id'], time() + (60 * 60 * 24 * 30), '/');
        header('Location: dashboard.php');
        exit();
    } else {
        $warning_msg[] = 'Incorrect email or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Login</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="form-container">
    <form action="" method="post" enctype="multipart/form-data" class="login">
        <h3>Login Now</h3>
        <div class="input-field">
            <p>Your Email <span>*</span></p>
            <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
        </div>
        <div class="input-field">
            <p>Your Password <span>*</span></p>
            <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
        </div>
        <p class="link">Don’t have an account? <a href="register.php">Register now</a></p>
        <input type="submit" name="submit" value="Login Now" class="btn"> 
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../js/script.js"></script>

<?php 
// Only include alert if a message exists
if (!empty($warning_msg)) {
    include '../components/alert.php';
}
?>
</body>
</html>
