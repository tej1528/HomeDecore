<?php
include('../admin/conection.php');
include('../function.php');
session_start();

if (!isset($_SESSION['username'])) {
  echo "<script>alert('Please login first'); window.location.href='../user_login.php';</script>";
  exit();
}

$name = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>payment page</title>

  <!-- bootstrap link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

  <style>
    * {
      box-sizing: border-box;
      font-family: 'Open Sans', sans-serif;
      font-size: 18px;
      /*   border: 1px solid black; */
      margin: 0;
      padding: 0;
    }

    body {
      margin: 0;
      /* padding: 10% 0; */
      position: relative;
      min-height: 100vh;
      background: white;
      display: flex;
      justify-content: center;
      animation: fadein 5s;
      animation-fill-mode: forwards;
    }

    .fadeIn {
      animation: fadein 5s;
      animation-fill-mode: forwards;
    }

    @keyframes fadein {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    label {
      display: block;
    }

    /* Model Container */

    .model {
      width: 900px;
      height: 700px;
      background: white;
      /*   font-size: 0; */
      color: white;
      position: relative;
      /*   animation: slideInFromLeft 1s cubic-bezier(0.68, -0.55, 0.265, 1.55); */
      animation-fill-mode: forwards;
    }

    /* .model:after {
    width: 30px;
    content: 'X';
    height: 30px;
    color: black;
    position: absolute;
    text-align: center;
    padding-top: 3px;
    top: 0;
    right: -30px;
    background-color: #bdc3c7;
} */

    @keyframes slideInFromLeft {
      0% {
        transform: translateY(-100%);
      }

      100% {
        transform: translateX(0);
      }
    }

    .room {
      width: 50%;
      height: 100%;
      background: url(https://images.unsplash.com/photo-1470274038469-958113db2384?auto=format&fit=crop&w=1875&q=80) no-repeat center center;
      background-size: cover;
      display: inline-block;
      vertical-align: top;
      position: relative;
    }

    .text-cover {
      position: absolute;
      bottom: 0;
      width: 100%;
      background: rgba(0, 0, 0, 0.7);
      padding: 20px
    }

    .text-cover>* {
      margin: 10px 0;
    }

    .text-cover h1 {
      font-size: 1.8rem;
    }

    .text-cover .price {
      color: #e67e22;
    }

    .text-cover .price span {
      font-size: 1.4rem;
      font-weight: 700;
    }

    .payment {
      width: 50%;
      height: 100%;
      color: #34495e;
      display: inline-block;
    }

    .receipt-box {
      padding: 20px 20px;
      border-bottom: 1px solid #34495e;
    }

    .receipt-box h3,
    .payment-info h3 {
      margin-bottom: 2rem;
    }

    .payment-info {
      padding: 20px;
    }


    input[type=text] {
      width: 100%;
      padding: 8px 10px 10px;
      margin: 15px 0;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .btn {
      padding: 15px 25px;
      border: none;
      color: white;
      width: 100%;
      display: block;
      background: #9b59b6;
      text-transform: uppercase;
    }

    .table {
      width: 100%;
      max-width: 100%;
      margin-bottom: 1rem;
      background-color: transparent;
    }

    .table td {
      font-size: 0.8rem;
      font-style: italic;
      padding: .25rem;
      vertical-align: top;

    }


    .table td:nth-child(2) {
      text-align: right;
    }

    body {
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.8rem;
    }

    .card {
      max-width: 2000px;
      margin: 2vh;
      border: 0px;
    }

    #three {
      width: 22px;
      height: 22px;
      margin-right: 3px;
      text-align: center;
      display: inline-block;
    }

    .btn {
      background-color: rgb(23, 4, 189);
      border-color: rgb(23, 4, 189);
      color: white;
      width: 100%;
      font-size: 0.7rem;
      margin: 4vh 0 1.5vh 0;
      margin-right: 50px;
      padding: 1.5vh;
      border-radius: 0;
    }

    .btn:focus {
      box-shadow: none;
      outline: none;
      box-shadow: none;
      color: white;
      -webkit-box-shadow: none;
      transition: none;
    }

    .btn:hover {
      color: white;
    }

    a {
      color: black;
    }

    a:hover {
      color: black;
      text-decoration: none;
    }

    input[type=checkbox] {
      width: unset;
      margin-bottom: unset;
    }

    .cart_img {
      width: 320px;
      height: 80px;
      object-fit: contain;
    }

    .model {
      width: 900px;
      height: 700px;
      background: white;
      color: white;
      position: relative;
      border: 3px solid #ccc;
      /* Add border property */
      padding: 10px;
      /* Adjust padding for better appearance */
    }

    .payment-info {
      padding: 20px;
    }

    .payment-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
    }

    .payment-buttons .btn {
      flex: 1;
      margin-right: 10px;
    }
  </style>
</head>

<body>
  <div class="model">
    <div class="room">
      <div class="text-cover">
        <h1>Danny's House</h1>
        <p class="price">120.00 <span>USD</span> / Night</p>
        <hr>
        <p>Entire Home Decor Item Available</p>
        <p>Tues, Oct 2, 2017 to Friday, Oct 5, 2017</p>
      </div>
    </div>

    <div class="payment" style="padding: 15px;">
      <div class="payment-info">
        <h3 style="border: 2px solid #ccc;padding:10px;text-align:center;">Payment Info</h3>
        <form>
          <div class="col-md-5">
            <h5>Order Details</h5>
            <hr>
            <div class="item" style="margin-top: 20px;">
              <?php
              $name = $_SESSION['username'];

              // Fetch cart details
              $user_id = $_SESSION['user_id'];
              $cart_query = "SELECT * FROM `cart_details` WHERE `user_id` = '$user_id'";

              $result = mysqli_query($conn, $cart_query);
              $result_count = mysqli_num_rows($result);

              $total_price = 0;

              if ($result_count > 0) {
                while ($row = mysqli_fetch_array($result)) {
                  $product_id = $row['product_id'];
                  $select_products = "SELECT * FROM `products` WHERE `product_id`='$product_id'";
                  $result_products = mysqli_query($conn, $select_products);

                  while ($row_product_price = mysqli_fetch_array($result_products)) {
                    $product_price = (int) str_replace("Rs.", "", $row_product_price['product_price']);
                    $price_table = $row_product_price['product_price'];
                    $product_title = $row_product_price['product_title'];
                    $product_image1 = $row_product_price['product_image1'];
                    $total_price += $product_price;
                    ?>
                    <div class="d-flex align-items-center mb-3">
                      <img src="../img/<?php echo $product_image1 ?>" class="cart_img me-3">
                      <div>
                        <p class="mb-1"><?php echo $product_title ?></p>
                        <strong><?php echo $price_table ?></strong>
                      </div>
                    </div>
                    <?php
                  }
                }
              }

              ?>
            </div>

            <div class="total" style="margin-top: 50px;">
              <div class="d-flex mb-6">
                <?php
                if ($result_count > 0) {
                  echo "<h5 class='px-1'>Total : <strong class='text-dark'>Rs. $total_price</strong></h5>";
                }
                ?>
              </div>
            </div>
          </div>

          <!-- Payment Buttons -->
          <div class="payment-info">
            <div class="payment-buttons">
              <a href="OnlinePayment.php" class="btn btn-primary">Online Payment</a>
              <a href="CODpayment.php" class="btn btn-primary">Cash On Delivery</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>