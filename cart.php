<?php
include('./admin/conection.php');
include('function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Decoration Item Selling - Cart</title>
  <!-- bootstrap v3.3.6 css -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/animate.min.css">
  <link rel="stylesheet" href="css/jquery-ui.min.css">
  <link rel="stylesheet" href="css/meanmenu.min.css">
  <link rel="stylesheet" href="lib/css/nivo-slider.css">
  <link rel="stylesheet" href="lib/css/preview.css">
  <link rel="stylesheet" href="css/slick.min.css">
  <link rel="stylesheet" href="css/lightbox.min.css">
  <link rel="stylesheet" href="css/material-design-iconic-font.css">
  <link rel="stylesheet" href="css/default.css">
  <link rel="stylesheet" href="style.min.css">
  <link rel="stylesheet" href="css/shortcode.css">
  <link rel="stylesheet" href="css/responsive.css">
  <script src="js/vendor/modernizr-3.11.2.min.js"></script>

  <style>
    body {
      font-size: 16px;
    }

    .py-100 {
      padding-top: 50px;
      padding-bottom: 50px;
    }

    .container {
      margin-top: 30px;
      margin-bottom: 30px;
    }

    .cart_img {
      width: 80px;
      height: 80px;
      object-fit: contain;
    }

    .input {
      width: 50px;
    }
  </style>
</head>

<body>
  <?php include_once "h1.php"; ?>

  <div class="heading-banner-area overlay-bg">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="heading-banner">
            <div class="heading-banner-title">
              <h2>Cart Product</h2>
            </div>
            <div class="breadcumbs pb-15">
              <ul>
                <li><a href="index.php">Home</a></li>
                <li>Cart</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container" style="margin-top: 30px;">
    <div class="row">
      <form action="" method="post">
        <table class="table table-bordered text-center text-dark">

          <?php

          if (isset($_SESSION['user_id'])):
            $user_id = $_SESSION['user_id'];  // ✅ use user_id instead of username
            $total_price = 0;

            $cart_query = "SELECT * FROM `cart_details` WHERE user_id = '$user_id'";
            $result = mysqli_query($conn, $cart_query);
            $result_count = mysqli_num_rows($result);

            if ($result_count > 0) {
              echo "
              <thead>
                  <tr>
                      <th>Product Title</th>
                      <th>Product Image</th>
                      <th>Product Price</th>
                      <th>Remove</th>
                      <th colspan='2'>Operation</th>
                  </tr>
              </thead>
              <tbody>";

              while ($row = mysqli_fetch_array($result)) {
                $product_id = $row['product_id'];
                $quantity = $row['quantity'];

                $select_products = "SELECT * FROM `products` WHERE product_id='$product_id'";
                $result_products = mysqli_query($conn, $select_products);

                while ($row_product = mysqli_fetch_array($result_products)) {
                  $product_price = (int) str_replace("Rs.", "", $row_product['product_price']);
                  $price_table = $row_product['product_price'];
                  $product_title = $row_product['product_title'];
                  $product_image1 = $row_product['product_image1'];

                  $total_price += $product_price * $quantity;
                  ?>
                  <tr>
                    <td><?php echo $product_title; ?></td>
                    <td><img src="./img/<?php echo $product_image1; ?>" class="cart_img"></td>
                    <td><?php echo $price_table; ?> x <?php echo $quantity; ?></td>
                    <td><input type="checkbox" name="removeitem[]" value="<?php echo $product_id; ?>"></td>
                    <td>
                      <input type="submit" class="bg-danger text-white px-3 py-2 mx-3" value="Remove" name="remove_cart">
                    </td>
                  </tr>
                  <?php
                }
              }
            } else {
              echo "<h1 class='text-danger text-center'>Cart is Empty...</h1>";
            }
            ?>
            </tbody>
          </table>

          <div class="d-flex mb-6">
            <?php if ($result_count > 0): ?>
              <h4 class="px-3">Total: <strong class="text-danger"><?php echo $total_price; ?></strong></h4>
              <input type="submit" class="bg-secondary text-white px-3 py-2 bordered-0 mx-3" value="Continue Shopping"
                name="continue_shopping">
              <button class="bg-secondary text-white p-3 py-2 bordered-0">
                <a href="./users_area/MainPayment.php" class="text-light text-decoration-none">Buy Now</a>
              </button>
            <?php else: ?>
              <input type="submit" class="bg-secondary text-white px-3 py-2 bordered-0 mx-3" value="Continue Shopping"
                name="continue_shopping">
            <?php endif; ?>

            <?php
            if (isset($_POST['continue_shopping'])) {
              echo "<script>window.open('index.php','_self')</script>";
            }
            ?>
          </div>
        <?php endif; ?>

        <?php if (!isset($_SESSION['user_id'])): ?>
          <h1 class='text-danger text-center'>Cart is Empty... Please <a href="./users_area/user_login.php">Login</a></h1>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <?php
  // ✅ Remove item function
  function remove_cart_item()
  {
    global $conn;
    if (isset($_POST['remove_cart'])) {
      $user_id = $_SESSION['user_id'];
      foreach ($_POST['removeitem'] as $remove_id) {
        $delete_query = "DELETE FROM `cart_details` WHERE product_id=$remove_id AND user_id='$user_id'";
        $run_delete = mysqli_query($conn, $delete_query);
        if ($run_delete) {
          echo "<script>window.open('cart.php','_self')</script>";
        }
      }
    }
  }
  remove_cart_item();

  // Call extra functions if required
  cart();
  total_cart_price();
  ?>
</body>

</html>