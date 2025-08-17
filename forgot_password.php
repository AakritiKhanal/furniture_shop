<?php
session_start();
include 'components/connect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

if (isset($_POST['send_otp'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        // Generate 6-digit OTP manually
        $otp = '';
        for ($i = 0; $i < 6; $i++) {
            $otp .= mt_rand(0, 9);
        }

        // Store in session with expiry (5 minutes)
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['otp_time'] = time() + (5 * 60); // expires in 5 mins

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'yourgmail@gmail.com';      // Your Gmail address
            $mail->Password = 'your-app-password';        // Your Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('yourgmail@gmail.com', 'Furniture Shop');
            $mail->addAddress($email); // dynamic email from user
            $mail->isHTML(false);
            $mail->Subject = 'Your OTP Code';
            $mail->Body = "Your OTP is: $otp\n\nValid for 5 minutes.\nDo not share it with anyone.";

            $mail->send();

            echo "<script>alert('Your OTP has been sent to $email'); window.location='reset_password.php';</script>";
            exit();
        } catch (Exception $e) {
            $error = "Failed to send OTP: " . $mail->ErrorInfo;
        }
    } else {
        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/user_style.css">
</head>
<body>
<div class="form-container">
    <form method="post" class="login">
        <h3>Forgot Password</h3>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <div class="input-field">
            <p>Enter your registered email <span>*</span></p>
            <input type="email" name="email" required class="box" placeholder="example@example.com">
        </div>
        <input type="submit" name="send_otp" value="Send OTP" class="btn">
    </form>
</div>
</body>
</html>
