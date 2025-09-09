<?php
include('./admin/conection.php');
include('function.php');

// Get category ID from URL
$category_id = $_GET['category_id'] ?? 1; // default to 1 if not provided
$category_name = $_GET['category_name'] ?? 'Products';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_name; ?></title>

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
</head>

<body>

    <!-- Header -->
    <?php include('header.php'); ?>

    <!-- Category Title -->
    <div class="container mt-5">
        <h2 class="mb-4"><?php echo $category_name; ?></h2>
        <div class="row">
            <?php
            // Fetch products of this category
            $select_query = "SELECT * FROM `products` WHERE categories_id='$category_id' ORDER BY rand()";
            $result = mysqli_query($conn, $select_query);

            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_image1 = $row['product_image1'];
                $product_price = $row['product_price'];

                echo "
            <div class='col-md-3 mt-4'>
                <div class='card h-100'>
                    <a href='item.php?product_id=$product_id'>
                        <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                    </a>
                    <div class='card-body d-flex flex-column'>
                        <h5 class='card-title'>$product_title</h5>
                        <p class='card-text text-truncate'>$product_description</p>
                        <p class='card-text text-success fw-bold'>₹ $product_price</p>
                        <a href='item.php?product_id=$product_id' class='btn btn-dark mt-auto'>View Details</a>
                    </div>
                </div>
            </div>";
            }
            ?>
        </div>
    </div>

    <!-- JS -->
    <script src="js/vendor/jquery-3.6.0.min.js"></script>
    <script src="js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.meanmenu.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/jquery.treeview.js"></script>
    <script src="js/lightbox.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="lib/js/jquery.nivo.slider.js"></script>
    <script src="lib/home.js"></script>
    <script src="js/jquery.nicescroll.min.js"></script>
    <script src="js/countdon.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/main.min.js"></script>
</body>

</html>