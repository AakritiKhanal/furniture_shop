<?php
include '../components/connect.php';
include'../components/alert.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    header('Location: login.php');
    exit;
}

if (isset($_POST['publish'])) {
    $id = unique_id();

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_STRING);

    $status = 'active';

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' . $image;

    $select_image = $conn->prepare("SELECT * FROM `products` WHERE image = ? AND seller_id = ?");
    $select_image->execute([$image, $seller_id]);

    if (!empty($image)) {
        if ($select_image->rowCount() > 0) {
            $warning_msg[] = 'Image name repeated. Please rename your image.';
        } elseif ($image_size > 2000000) {
            $warning_msg[] = 'Image size is too large';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    } else {
        $image = '';
    }

    if (empty($warning_msg)) {
        $insert_product = $conn->prepare("INSERT INTO `products` (id, seller_id, name, price, image, stock, product_detail, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
        $success_msg = 'Product inserted successfully';
    }
}

if (isset($_POST['draft'])) {
    $id = unique_id();

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_STRING);

    $status = 'deactive';

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' . $image;

    $select_image = $conn->prepare("SELECT * FROM `products` WHERE image = ? AND seller_id = ?");
    $select_image->execute([$image, $seller_id]);

    if (!empty($image)) {
        if ($select_image->rowCount() > 0) {
            $warning_msg[] = 'Image name repeated. Please rename your image.';
        } elseif ($image_size > 2000000) {
            $warning_msg[] = 'Image size is too large';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    } else {
        $image = '';
    }

    if (empty($warning_msg)) {
        $insert_product = $conn->prepare("INSERT INTO `products` (id, seller_id, name, price, image, stock, product_detail, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
        $success_msg = 'Product saved as a draft successfully';
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width" initial-scale=1.0">
    <title>ADD PRODUCT PAGE</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        <section class="post-editor">
    <div class="heading">
        <h1>add product</h1>
            </div>
            <div class="form-container">
                <form action="" method="post" enctype="multipart/form-data" class="register">
<div class="input-field">
    <p>product name<span>*</span></p>
    <input type="text" name="name" maxlength="100" placeholder="add product name" required class="box">

</div>
<div class="input-field">
    <p>product price<span>*</span></p>
    <input type="number" name="price" maxlength="100" placeholder="add product price" required class="box">

</div>
<div class="input-field">
    <p>product detail<span>*</span></p>
     <textarea name="description" required maxlength="1000" placeholder="add product description" class="box"></textarea>

</div>
<div class="input-field">
    <p>product stock<span>*</span></p>
    <input type="number" name="stock" maxlength="10" min="0" max="9999999999" placeholder="add product stock" required class="box">

</div>
<div class="input-field">
    <p>product image<span>*</span></p>
    <input type="file" name="image" accept="image/*" required class="box">

</div>
<div class="flex-btn">
    <input type="submit" name="publish" value="add product" class="btn">
    <input type="submit" name="draft" value="save as draft" class="btn">
</div>
                </form>
            </div>
 


</section>

        
    </div>
    </div>
 
        
 


    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../js/admin_script.js"></script>
    <?php include'../components/alert.php'; ?>
</body>
</html>
