<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"> <!-- Optional -->
</head>
<body>

<?php include 'components/user_header.php'; ?>

 
        <div class="container">
  <div class="imgBox">
    <img src="images/image/background.jpg" alt="Image">
  </div>
  <div class="textBox">
    <h1>we pride ourselves on <br> exceptional furniture </h1>
    <p><a href="menu.php" class="btn">shop now</a></p>
  </div>
</div>

<div class="service">
        <div class="heading">
        <h1>our services</h1>
        
    </div>
    <div class="box-container">
    
        <div class="box">
            <div class="icon">
                <div class="icon-box">
                    <img src="images/image/services.png" class="img1">
                    <img src="images/image/services (1).png" class="img2">
                </div>
            </div>
            <div class="detail">
                <h4>delivery</h4>
                <span>100% secure</span>
            </div>
        </div>
                <div class="box">
            <div class="icon">
                <div class="icon-box">
                    <img src="images/image/services (2).png" class="img1">
                    <img src="images/image/services (3).png" class="img2">
                </div>
            </div>
            <div class="detail">
                <h4>support</h4>
                <span>24*7 hours</span>
            </div>
        </div>
           <div class="box">
            <div class="icon">
                <div class="icon-box">
                    <img src="images/image/services (5).png" class="img1">
                    <img src="images/image/services (6).png" class="img2">
                </div>
            </div>
            <div class="detail">
                <h4>payment</h4>
                <span>100% secure</span>
            </div>
        </div>
           <div class="box">
            <div class="icon">
                <div class="icon-box">
                    <img src="images/image/service.png" class="img1">
                    <img src="images/image/service (1).png" class="img2">
                </div>
            </div>
            <div class="detail">
                <h4>returns</h4>
                <span>24*7 free returns</span>
            </div>
        </div>
   <div class="box">
            <div class="icon">
                <div class="icon-box">
                    <img src="images/image/services (7).png" class="img1">
                    <img src="images/image/services (8).png" class="img2">
                </div>
            </div>
            <div class="detail">
                <h4>gift services</h4>
                <span>supports gift services</span>
            </div>
        </div>
    </div>
</div>
<div class="categories">
    <div class="heading">
        <h1>categories features</h1>
        
    </div>
    <div class="box-container">
        <div class="box">
            <img src="images/image/sf (2).png">
            <a href="menu.php" class="btn">living</a>
        </div>
        <div class="box">
            <img src="images/image/dining1 (1).png">
            <a href="menu.php" class="btn">dining</a>
        </div>
        <div class="box">
            <img src="images/image/bed3 (2).jpg">
            <a href="menu.php" class="btn">beding</a>
        </div>
        <div class="box">
            <img src="images/image/outdoor1 (2).jpg">
            <a href="menu.php" class="btn">outdoor</a>
        </div>
         <div class="box">
            <img src="images/image/office1.jpg">
            <a href="menu.php" class="btn">office</a>
        </div>
        <div class="box">
            <img src="images/image/kitchen1 (1).jpg">
            <a href="menu.php" class="btn">kitchen</a>
        </div>
        
    </div>

</div>

<?php include 'components/footer.php';

?>
      

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/user_script.js"></script>
<?php include 'components/alert.php'; ?>
</body>
</html>
