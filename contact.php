<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

if (isset($_POST['send_message'])) {
    if ($user_id != '') {
        $id = unique_id();
        
        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);

        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        $subject = $_POST['subject'];
        $subject = filter_var($subject, FILTER_SANITIZE_STRING);

        $message = $_POST['message'];
        $message = filter_var($message, FILTER_SANITIZE_STRING);

        $verify_message = $conn->prepare("SELECT * FROM `message` WHERE user_id = ? AND name = ? AND email = ? AND subject = ? AND message = ?");
        $verify_message->execute([$user_id, $name, $email, $subject, $message]);

        if ($verify_message->rowCount() > 0) {
            $warning_msg[] = 'Message already exists.';
        } else {
            $insert_message = $conn->prepare("INSERT INTO `message` (id, user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_message->execute([$id, $user_id, $name, $email, $subject, $message]);
            $success_msg[] = 'Message sent successfully.';
        }

    } else {
        $warning_msg[] = 'Please login first.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us Page</title>

    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"> <!-- Optional -->
</head>
<body>
<?php include 'components/user_header.php'; ?>
<div class="banner">
    
    <div class="detail">
        
        <h1>Contact Us</h1>
        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Exercitationem,<br>
     incidunt dicta facilis voluptates, explicabo harum cumque magni commodi omnis ipsam ea et minus nostrum suscipit?</p>
        <span><a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Contact Us</span>
</div>
</div>
<div class="services">
    <div class="heading">
        <h1>Our Services</h1>
        <p>Just A Few Click To Make The Reservation Online For Saving Your Time And Money</p>

    </div>
    <div class="box-container">
        <div class="box">
            <img src="images/image/0.png">
            <div>
                <h1>Free Shipping Fast</h1>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Laudantium, natus.</p>

            </div>
        </div>
            <div class="box">
            <img src="images/image/1.png">
            <div>
                <h1>money back and gurantee
                </h1>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Laudantium, natus.</p>
                
            </div>
        </div>
            <div class="box">
            <img src="images/image/2.png">
            <div>
                <h1>online support 24/7</h1>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Laudantium, natus.</p>
                
            </div>
        </div>
    </div>
</div>
 <div class="form-container">
    <div class="heading">
        <h1>drop us a line</h1>
        <p>Just A Few Click To Make The Reservation Online For Saving Your Time And Money</p>

    </div>
    <form action="" method="post" class="register">
        <div class="input-field">
            <label>name<sup>*</sup></label>
            <input type="text" name="name" required placeholder="enter your name" class="box">
        </div>
          <div class="input-field">
            <label>email<sup>*</sup></label>
            <input type="email" name="email" required placeholder="enter your email" class="box">
        </div>
          <div class="input-field">
            <label>subject<sup>*</sup></label>
            <input type="text" name="subject" required placeholder="reason.." class="box">
        </div>
          <div class="input-field">
            <label>comment<sup>*</sup></label>
            <textarea name="message" cols="30" rows="10" required placeholder="" class="box"></textarea>
        </div>
        <button type="submit" name="send_message" class="btn">send message</button>
</form>
 </div>
 <div class="address">
    <div class="heading">
        <h1>our contact details</h1>
        <p>Just A Few Click To Make The Reservation Online For Saving Your Time And Money</p>

    </div>
    <div class="box-container">
        <div class="box">
            <i class="bx bxs-map-alt"></i>
        <div>
        <h4>address</h4>
        <p>Chitwan,Nepal<br>Asia</p>
    </div>
</div>
            <div class="box">
            <i class="bx bxs-phone-incoming"></i>
        <div>
        <h4>phone number</h4>
        <p>+977 9809175000</p>
     <p>+977 9809175000</p>
</div>
 </div>
 
            <div class="box">
            <i class="bx bxs-envelope"></i>
        <div>
        <h4>email</h4>
        <p>seller@gmail.com</p>
     <p>admin@gmail.com</p>
</div>
 </div>


</div>
</div>
<?php include 'components/footer.php';

?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>







 
 
</body>
</html>