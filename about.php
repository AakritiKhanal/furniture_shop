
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


<div class="banner">
    
    <div class="detail">
        
        <h1>about us</h1>
        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Exercitationem,<br>
     incidunt dicta facilis voluptates, explicabo harum cumque magni commodi omnis ipsam ea et minus nostrum suscipit?</p>
        <span><a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>about us</span>
</div>
</div>
<div class="about">
          <div class="box-container">

        <div class="box">
            
        <div class="heading">
            <span>Interior Furniture Design</span>
            <h1>About Us</h1>
               </div>
            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. A deleniti autem ipsum magnam delectus
                aspernatur fugit animi voluptatum tempora amet similique repellat fuga, facere rem beatae dolor 
                doloribus repellendus? Unde nostrum odio expedita modi. Sed voluptate voluptatum excepturi voluptatem
                nulla corrupti assumenda quis deserunt, consectetur, vitae laborum omnis voluptatibus quo, repellat cumque
                 earum sint reprehenderit eligendi! Laborum obcaecati officia facilis quia ratione tenetur quod illo, saepe rerum,
                  ad dicta dignissimos quibusdam quos natus fuga. Ducimus iure consequatur exercitationem vitae, perspiciatis non doloremque 
                  accusantium cupiditate, labore esse est maxime facere tempore nobis quod maiores eos repellat, dignissimos harum aspernatur laborum deleniti.</p>
                  <div class="flex-btn">
                    <a href="menu.php" class="btn">explore our products</a>
                    <a href="menu.php" class="btn">visit our shop</a>
                
                   </div>           
</div>
<div class="box">
    <img src="images/image/about.png" class="img">
</div>
        </div>

</div>
<div class="team">
    <div class="heading">
        <span>our team</span>
        <h1>Quality & passion with our services</h1>
    </div>
    <div class="box-container">
        <div class="box">
            <img src="images/image/pic-1.png" class="img">
            <div class="content"></div>
            <!-- <img src="images/image/shape-19.png" alt="" class="shap"> -->
            <h2>CEO</h1>
        </div>
         <div class="box">
            <img src="images/image/pic-2.png" class="img">
            <div class="content"></div>
            <!-- <img src="images/image/shape-19.png" alt="" class="shap"> -->
            <h2>Manager</h1>
        </div>
         <div class="box">
            <img src="images/image/pic-3.png" class="img">
            <div class="content"></div>
            <!-- <img src="images/image/shape-19.png" alt="" class="shap"> -->
            <h2>Accountant</h1>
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