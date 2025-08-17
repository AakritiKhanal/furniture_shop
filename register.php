<?php
include '../components/connect.php';

if (isset($_POST['submit'])) {
    $id = unique_id();

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $pass = $_POST['pass']; // raw password
    $cpass = $_POST['cpass'];

    $validation_passed = true;

    // ✅ Name must only contain letters and spaces
    if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $warning_msg[] = 'Name must contain only alphabets and spaces.';
        $validation_passed = false;
    }

    // ✅ Email must start with letter and be valid format
    if (!preg_match("/^[a-zA-Z][a-zA-Z0-9._%+-]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
        $warning_msg[] = 'Enter a valid email that starts with a letter.';
        $validation_passed = false;
    }

    // ✅ Password: min 6 chars, must include letter, number, symbol
    if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{6,}$/", $pass)) {
        $warning_msg[] = 'Password must be at least 6 characters long and include a letter, number, and symbol.';
        $validation_passed = false;
    }

    // ✅ Confirm password match
    if ($pass !== $cpass) {
        $warning_msg[] = 'Confirm password not matched!';
        $validation_passed = false;
    }

    if ($validation_passed) {

        // ✅ Password Hashing Algorithm Starts Here
        $pass_hashed = password_hash($pass, PASSWORD_DEFAULT);
        // ✅ Password Hashing Algorithm Ends Here

        $image = $_FILES['image']['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $rename = unique_id() . '.' . $ext;
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $rename;

        $select_seller = $conn->prepare("SELECT * FROM `sellers` WHERE email = ?");
        $select_seller->execute([$email]);

        if ($select_seller->rowCount() > 0) {
            $warning_msg[] = 'Email already exists!';
        } else {
            $insert_seller = $conn->prepare("INSERT INTO `sellers` (id, name, email, password, image) VALUES (?, ?, ?, ?, ?)");
            $insert_seller->execute([$id, $name, $email, $pass_hashed, $rename]);
            move_uploaded_file($image_tmp_name, $image_folder);
            $success_msg[] = 'New seller registered! Please login now.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="form-container">
    <form action="" method="post" enctype="multipart/form-data" class="register">
        <h3>Register now</h3>
        <div class="flex">
            <div class="col">
                <div class="input-field">
                    <p>Your name <span>*</span></p>
                    <input type="text" name="name" placeholder="Enter your name" maxlength="50" required class="box">
                </div>
                <div class="input-field">
                    <p>Your email <span>*</span></p>
                    <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
                </div>
            </div>
            <div class="col">
                <div class="input-field">
                    <p>Your password <span>*</span></p>
                    <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
                </div>
                <div class="input-field">
                    <p>Confirm password <span>*</span></p>
                    <input type="password" name="cpass" placeholder="Confirm your password" maxlength="50" required class="box">
                </div>
            </div>
        </div>
        <div class="input-field">
            <p>Your profile <span>*</span></p>
            <input type="file" name="image" accept="image/*" required class="box">
        </div>
        <p class="link">Already have an account? <a href="login.php">Login now</a></p>
        <input type="submit" name="submit" value="Register now" class="btn"> 
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../js/script.js"></script>
<?php include '../components/alert.php'; ?>
</body>
</html>
