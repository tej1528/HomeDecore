<?php
include('./admin/conection.php');
include('function.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>

	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- animate css -->
	<link rel="stylesheet" href="css/animate.min.css">
	<!-- jquery-ui.min css -->
	<link rel="stylesheet" href="css/jquery-ui.min.css">
	<!-- meanmenu css -->
	<link rel="stylesheet" href="css/meanmenu.min.css">
	<!-- nivo-slider css -->
	<link rel="stylesheet" href="lib/css/nivo-slider.css">
	<link rel="stylesheet" href="lib/css/preview.css">
	<!-- slick css -->
	<link rel="stylesheet" href="css/slick.min.css">
	<!-- lightbox css -->
	<link rel="stylesheet" href="css/lightbox.min.css">
	<!-- material-design-iconic-font css -->
	<link rel="stylesheet" href="css/material-design-iconic-font.css">
	<!-- All common css of theme -->
	<link rel="stylesheet" href="css/default.css">
	<!-- style css -->
	<link rel="stylesheet" href="style.min.css">
	<!-- shortcode css -->
	<link rel="stylesheet" href="css/shortcode.css">
	<!-- responsive css -->
	<link rel="stylesheet" href="css/responsive.css">
	<!-- modernizr css -->
	<script src="js/vendor/modernizr-3.11.2.min.js"></script>

	<style>

	</style>
</head>

<body>
	<!--navbar-->
	<!-- HEADER-AREA START -->
	<?php include_once("h1.php"); ?>

	<!--images-->
	<div class="row" style="margin-left: 50px;">
		<div class="col-md-13">
			<div class="row">

				<!--fetch product in page-->
				<?php
				$select_query = "SELECT * FROM `products` WHERE categories_id='6' ORDER BY rand() LIMIT 0,16";
				$result = mysqli_query($conn, $select_query);
				while ($row = mysqli_fetch_assoc($result)) {
					$product_id = $row['product_id'];
					$product_title = $row['product_title'];
					$product_description = $row['product_description'];
					$product_image1 = $row['product_image1'];
					$product_price = $row['product_price'];

					echo "
   <div class='col-md-3 mt-5'>
    <div class='card' style='width: 18rem;'>
        <a href='item.php?product_id=$product_id'>
            <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
        </a>
        <div class='card-body'>
            <p class='card-text'>$product_description</p>
            <p class='card-text font-weight-bold'>$product_title</p>
            <p class='card-text text-success'>₹ $product_price</p>
            <a href='item.php?product_id=$product_id' class='btn btn-dark btn-sm w-100'>View Details</a>
        </div>
    </div>
</div>";
				}
				?>



			</div>
		</div>
	</div>
	<!-- jquery latest version -->
	<script src="js/vendor/jquery-3.6.0.min.js"></script>
	<script src="js/vendor/jquery-migrate-3.3.2.min.js"></script>
	<!-- bootstrap js -->
	<script src="js/bootstrap.bundle.min.js"></script>
	<!-- jquery.meanmenu js -->
	<script src="js/jquery.meanmenu.js"></script>
	<!-- slick.min js -->
	<script src="js/slick.min.js"></script>
	<!-- jquery.treeview js -->
	<script src="js/jquery.treeview.js"></script>
	<!-- lightbox.min js -->
	<script src="js/lightbox.min.js"></script>
	<!-- jquery-ui js -->
	<script src="js/jquery-ui.min.js"></script>
	<!-- jquery.nivo.slider js -->
	<script src="lib/js/jquery.nivo.slider.js"></script>
	<script src="lib/home.js"></script>
	<!-- jquery.nicescroll.min js -->
	<script src="js/jquery.nicescroll.min.js"></script>
	<!-- countdon.min js -->
	<script src="js/countdon.min.js"></script>
	<!-- wow js -->
	<script src="js/wow.min.js"></script>
	<!-- plugins js -->
	<script src="js/plugins.js"></script>
	<!-- main js -->
	<script src="js/main.min.js"></script>
</body>

</html>