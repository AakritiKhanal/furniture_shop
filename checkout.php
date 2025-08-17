<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    header('location:login.php');
    exit();
}

if (isset($_POST['place_order'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $address = filter_var(
        $_POST['flat'] . ',' . $_POST['street'] . ',' . $_POST['city'] . ',' . $_POST['country'],
        FILTER_SANITIZE_STRING
    );
    $address_type = filter_var($_POST['address_type'], FILTER_SANITIZE_STRING);
    $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);

    $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
    $verify_cart->execute([$user_id]);

    if (isset($_GET['get_id'])) {
        $get_product = $conn->prepare("SELECT * FROM `products` WHERE id = ? LIMIT 1");
        $get_product->execute([$_GET['get_id']]);

        if ($get_product->rowCount() > 0) {
            while ($fetch_p = $get_product->fetch(PDO::FETCH_ASSOC)) {
                $seller_id = $fetch_p['seller_id'];
                $insert_order = $conn->prepare("
                    INSERT INTO `orders` 
                    (id, user_id, seller_id, name, number, email, address, address_type, method, product_id, price, qty) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $insert_order->execute([
                    uniqid(), $user_id, $seller_id, $name, $number, $email,
                    $address, $address_type, $method, $fetch_p['id'], $fetch_p['price'], 1
                ]);
                header('location:order.php');
                exit();
            }
        }
    } elseif ($verify_cart->rowCount() > 0) {
        while ($f_cart = $verify_cart->fetch(PDO::FETCH_ASSOC)) {
            $s_products = $conn->prepare("SELECT * FROM `products` WHERE id = ? LIMIT 1");
            $s_products->execute([$f_cart['product_id']]);
            $f_product = $s_products->fetch(PDO::FETCH_ASSOC);
            $seller_id = $f_product['seller_id'];
            
            $insert_order = $conn->prepare("
                INSERT INTO `orders`
                (id, user_id, seller_id, name, number, email, address, address_type, method, product_id, price, qty)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $insert_order->execute([
                uniqid(), $user_id, $seller_id, $name, $number, $email,
                $address, $address_type, $method, $f_cart['product_id'], $f_cart['price'], $f_cart['qty']
            ]);
        }
        if ($insert_order) {
            $conn->prepare("DELETE FROM `cart` WHERE user_id = ?")
                ->execute([$user_id]);
            header('location:order.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet">
    <script src="https://khalti.com/static/khalti-checkout.js"></script>
</head>
<body>
<?php include 'components/user_header.php'; ?>

<div class="banner">
  <div class="detail">
    <h1>Checkout</h1>
    <span><a href="home.php">home</a>
      <i class="bx bx-right-arrow-alt"></i>
      checkout
    </span>
  </div>
</div>

<div class="checkout">
  <div class="heading">
    <h1>Checkout Summary</h1>
  </div>

  <div class="row">
    <form method="post" class="register">
      <h3>Billing Details</h3>
      <div class="flex">
        <div class="box">
          <!-- User Info Fields -->
          <?php
          $payment_method = $_POST['method'] ?? '';
          ?>
          <div class="input-field">
            <p>Payment Method *</p>
            <select name="method" id="method" class="input" required>
              <option value="cash on delivery"
                <?= $payment_method === 'cash on delivery' ? 'selected' : '' ?>>
                Cash on Delivery
              </option>
              <option value="online_banking"
                <?= $payment_method === 'online_banking' ? 'selected' : '' ?>>
                Online Banking
              </option>
            </select>
          </div>
          <div id="khaltiSection" style="display:none; margin-top:10px;">
            <button type="button" id="khalti-button" class="btn"
              style="background: #5a2ca0;">Pay with Khalti</button>
          </div>
        </div>
      </div>
      <button type="submit" name="place_order" id="placeOrderBtn"
        class="btn">Place Order</button>
    </form>

    <div class="summary">
      <h3>My Bag</h3>
      <div class="box-container">
        <?php
        $grand_total = 0;
        if (isset($_GET['get_id'])) {
          $sel = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
          $sel->execute([$_GET['get_id']]);
          while ($f = $sel->fetch(PDO::FETCH_ASSOC)) {
            $gr = $f['price'];
            $grand_total += $gr;
            ?>
            <div class="flex">
              <img src="uploaded_files/<?= $f['image']; ?>" class="image">
              <div>
                <h3 class="name"><?= $f['name']; ?></h3>
                <p class="price">Rs.<?= $f['price']; ?>/-</p>
              </div>
            </div>
            <?php
          }
        } else {
          $cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
          $cart->execute([$user_id]);
          while ($c = $cart->fetch(PDO::FETCH_ASSOC)) {
            $prod = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
            $prod->execute([$c['product_id']]);
            $fp = $prod->fetch(PDO::FETCH_ASSOC);
            $sub = $c['qty'] * $fp['price'];
            $grand_total += $sub;
            ?>
            <div class="flex">
              <img src="uploaded_files/<?= $fp['image']; ?>" class="image">
              <div>
                <h3 class="name"><?= $fp['name']; ?></h3>
                <p class="price">Rs.<?= $fp['price']; ?> x <?= $c['qty']; ?></p>
              </div>
            </div>
            <?php
          }
        }
        ?>
      </div>
      <div class="grand-total">
        <span>Total:</span>
        <p>Rs.<?= $grand_total; ?>/-</p>
      </div>
    </div>
  </div>
</div>

<?php include 'components/footer.php'; ?>

<script>
  // Show Khalti only if "Online Banking" is selected
  const methodSelect = document.getElementById('method');
  const khaltiSection = document.getElementById('khaltiSection');
  methodSelect.addEventListener('change', () => {
    khaltiSection.style.display = methodSelect.value === 'online_banking' ? 'block' : 'none';
  });
  // Initial check
  if (methodSelect.value === 'online_banking') khaltiSection.style.display = 'block';
</script>

<script>
  // Khalti integration
  const khaltiConfig = {
    publicKey: 'test_public_key_dc74e8649e9a449e9e6d4a7a3f707c69',
    productIdentity: '<?= isset($_GET['get_id']) ? $_GET['get_id'] : 'cart_payment'; ?>',
    productName: 'Order Payment',
    productUrl: window.location.href,
    paymentPreference: ['KHALTI'],
    eventHandler: {
      onSuccess(payload) {
        fetch('verify_khalti.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            document.querySelector('button[name="place_order"]').click();
          } else {
            alert('Payment verification failed!');
          }
        });
      },
      onError(error) {
        console.error(error);
        alert('Payment failed!');
      },
      onClose() { console.log('Khalti closed'); }
    }
  };
  const checkout = new KhaltiCheckout(khaltiConfig);
  document.getElementById('khalti-button').onclick = () => {
    checkout.show({ amount: <?= $grand_total * 100; ?> });
  };
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alert.php'; ?>

</body>
</html>
