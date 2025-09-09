<?php
include('../admin/conection.php');
include('../function.php');
session_start();

// Make sure user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    die("You must be logged in to access this page.");
}

$user_id = $_SESSION['user_id'];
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
        body {
            display: flex;
            background-color: #f8f8ff;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        .card {
            max-width: 2000px;
            margin: 2vh;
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
    </style>
</head>

<body>

    <div class="py-5 mt-2">
        <h3 style="margin-left: 180px;">Online Payment Process</h3>
        <h3 class="head" style="margin-left: 650px;margin-top:40px;"></h3>

        <div class="container">
            <div class="card">
                <div class="card-body">
                    <form action="OnlinePaymentQuery.php" method="post">
                        <div class="row">
                            <div class="col-md-7">
                                <h4>Basic Details</h4>
                                <hr>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Email</label>
                                    <input type="email" required name="email" placeholder="abc@gmail.com"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Pincode</label>
                                    <input type="text" required name="pincode" placeholder="123 456"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Mobile No</label>
                                    <input type="text" required name="phone" placeholder="1234567890"
                                        class="form-control">
                                </div>
                                <div class="col-md-11 mb-3">
                                    <label class="fw-bold">Address</label>
                                    <input type="text" required name="address" placeholder="Address"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Card Number</label>
                                    <input type="text" required name="cardnumber" placeholder="0000 0000 0000"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Expiry</label>
                                    <input type="text" required name="Expiry" placeholder="MM/YY" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">CVV</label>
                                    <input type="text" required name="cvv" placeholder="---" class="form-control">
                                </div>

                                <div class="row">
                                    <div class="col-md-9">
                                        <input type="hidden" name="payment_mode" value="Online Payment">
                                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                        <button type="submit" name="placeorder" class="btn btn-primary">Confirm
                                            Order</button>
                                    </div>
                                </div>
                            </div>
                    </form>

                    <div class="col-md-5">
                        <h4>Order Details</h4>
                        <hr>
                        <div class="item" style="margin-top: 20px;">
                            <?php
                            $total_price = 0;
                            $cart_query = "SELECT * FROM `cart_details` WHERE user_id = '$user_id'";
                            $result = mysqli_query($conn, $cart_query);
                            $result_count = mysqli_num_rows($result);

                            if ($result_count > 0) {
                                while ($row = mysqli_fetch_array($result)) {
                                    $product_id = $row['product_id'];
                                    $select_products = "SELECT * FROM `products` WHERE product_id='$product_id'";
                                    $result_products = mysqli_query($conn, $select_products);

                                    while ($row_product_price = mysqli_fetch_array($result_products)) {
                                        $product_price = str_replace("Rs.", "", $row_product_price['product_price']);
                                        $price_table = $row_product_price['product_price'];
                                        $product_title = $row_product_price['product_title'];
                                        $product_image1 = $row_product_price['product_image1'];

                                        $total_price += (int) $product_price;
                                        ?>
                                        <tr>
                                            <td><?php //echo $product_title ?></td>
                                        </tr>
                                        <td><img src="../img/<?php echo $product_image1 ?>" class="cart_img"></td>
                                        <td><?php echo $price_table ?></td>
                                        <hr>
                                        </tr>
                                        <?php
                                    }
                                }
                            }
                            ?>
                            <div class="total" style="margin-top: 100px;">
                                <!-- total cart price -->
                                <div class="d-flex mb-6">
                                    <?php
                                    if ($result_count > 0) {
                                        echo " <h5 class='px-1'>Total : <strong class='text-dark'> $total_price </strong></h5>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>