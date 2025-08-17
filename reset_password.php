<?php
session_start();
include 'components/connect.php';

$error = "";

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_otp'])) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['submit'])) {
    $entered_otp = $_POST['otp'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if (time() > $_SESSION['otp_expiry']) {
        $error = "OTP has expired! Please request a new one.";
    } elseif ($entered_otp != $_SESSION['reset_otp']) {
        $error = "Invalid OTP!";
    } elseif ($new_pass !== $confirm_pass) {
        $error = "Passwords do not match!";
    } else {
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);

        $update_pass = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update_pass->execute([$hashed_pass, $_SESSION['reset_email']]);

        unset($_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['otp_expiry']);

        echo "<script>alert('Password reset successful!'); window.location='login.php';</script>";
        exit();
    }
}
?>

<form method="POST">
    <h2>Reset Password</h2>
    <input type="text" name="otp" placeholder="Enter OTP" required>
    <input type="password" name="new_password" placeholder="New Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit" name="submit">Reset Password</button>
    <p style="color:red;"><?= $error ?></p>
</form>
