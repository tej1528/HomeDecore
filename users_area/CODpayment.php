<?php
include('../admin/conection.php');
include('../function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            background-color: #f8f8ff;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        .card {
            max-width: 1200px;
            margin: 2vh;
            border: 2px solid #ccc;
            padding: 20px;
        }

        .btn {
            background-color: rgb(23, 4, 189);
            border-color: rgb(23, 4, 189);
            color: white;
            width: 100%;
            font-size: 0.8rem;
            padding: 1.5vh;
        }

        .btn:hover {
            color: white;
        }

        .cart_img {
            width: 120px;
            height: 80px;
            object-fit: contain;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <h3>Payment Process</h3>
        <div class="card">
            <form action="CODPaymentQuery.php" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Basic Details</h4>
                        <hr>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" required name="email" class="form-control" placeholder="abc@gmail.com">
                        </div>
                        <div class="mb-3">
                            <label>Pincode</label>
                            <input type="text" required name="pincode" class="form-control" placeholder="123456">
                        </div>
                        <div class="mb-3">
                            <label>Mobile No</label>
                            <input type="text" required name="phone" class="form-control" placeholder="1234567890">
                        </div>
                        <div class="mb-3">
                            <label>Address</label>
                            <input type="text" required name="address" class="form-control" placeholder="Address">
                        </div>
                        <input type="hidden" name="payment_mode" value="COD">
                        <button type="submit" name="placeorderbtn" class="btn btn-primary">Confirm Payment</button>
                    </div>

                    <div class="col-md-6">
                        <h4>Order Details</h4>
                        <hr>
                        <?php
                        $user_id = $_SESSION['user_id'];
                        $total_price = 0;
                        $cart_query = "SELECT * FROM `cart_details` WHERE user_id = '$user_id'";
                        $result = mysqli_query($conn, $cart_query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_array($result)) {
                                $product_id = $row['product_id'];
                                $select_products = "SELECT * FROM `products` WHERE product_id='$product_id'";
                                $result_products = mysqli_query($conn, $select_products);
                                while ($prod = mysqli_fetch_array($result_products)) {
                                    $product_price = str_replace("Rs.", "", $prod['product_price']);
                                    $total_price += (int) $product_price;
                                    ?>
                                    <div class="d-flex mb-3">
                                        <img src="../img/<?php echo $prod['product_image1']; ?>" class="cart_img me-3">
                                        <div>
                                            <?php echo $prod['product_title']; ?><br><strong><?php echo $prod['product_price']; ?></strong>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                            echo "<h5>Total: Rs. $total_price</h5>";
                        } else {
                            echo "<p>Cart is empty</p>";
                        }
                        ?>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>