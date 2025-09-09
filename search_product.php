<?php
include('./admin/conection.php');
include('function.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Home Decoration Item Selling</title>

	<!-- bootstrap v3.3.6 css -->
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




	<title>cart details</title>

	<style>
		.cart_img {
			width: 80px;
			height: 80px;
			object-fit: contain;
		}
	</style>
</head>

<body>
	<!--navbar-->

	<!--navbar-->
	<!-- HEADER-AREA START -->
	<!-- HEADER-AREA START -->
	<?php
	include_once "header2.php";
	?>

	<div class="main-menu  d-none d-md-block">
		<nav>
			<ul>


				<li><a href="index.php">home</a>
				</li>
				<li><a href="iproduct.php">products</a>
					<div class="sub-menu menu-scroll">
						<ul>
							<li class="menu-title">Page's</li>
							<li><a href="fountain.php">Fountain</a></li>
							<li><a href="mirror.php">Mirror</a></li>
							<li><a href="wallshelves.php">Wallshelves</a></li>
							<li><a href="wallart.php">Wall Art</a></li>
							<li><a href="clock.php">Clock</a></li>
							<li><a href="showpiece.php">showpiece</a></li>
							<li><a href="light.php">Light</a></li>
							<li><a href="photoframe.php">Photofram</a></li>

						</ul>
					</div>
				</li>
				<li><a href="Contact_us.php">contact</a></li>
				<li><a href="about.php">About Us</a></li>
				<li><a href="cart.php">Cart</a></li>
			</ul>
		</nav>
	</div>
	<!-- MAIN-MENU END -->
	</header>
	<!-- HEADING-BANNER START -->
	<div class="heading-banner-area overlay-bg">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="heading-banner">
						<div class="heading-banner-title">
							<h2>Search Product</h2>
						</div>
						<div class="breadcumbs pb-15">
							<ul>
								<li><a href="index.php">Home</a></li>
								<li>search Product</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<!--call the search product function-->
	<?php
	search_product();
	?>


	<!--search product-->



	<?php
	function search_product()
	{
		global $conn;
		if (isset($_GET['search_data_product'])) {
			$search_data_value = $_GET['search_data'];
			$search_query = "select * from `products` where product_keyword like '%$search_data_value%' ";
			$result_query = mysqli_query($conn, $search_query);

			$num_of_rows = mysqli_num_rows($result_query);
			if ($num_of_rows == 0) {
				echo "<h2 class='text-center text-danger'>this product is not available</h2>";
			} else {
				$count = 0;//initiolize a counter
				echo "<div class='row'>";

				while ($row = mysqli_fetch_assoc($result_query)) {
					$product_id = $row['product_id'];
					$product_title = $row['product_title'];
					$product_description = $row['product_description'];
					$product_image1 = $row['product_image1'];
					$product_price = $row['product_price'];
					$categories_id = $row['categories_id'];
					$product_keyword = $row['product_keyword'];

					//if the counter is a multiple of 3 to start new row
					if ($count % 4 == 0 && $count != 0) {
						echo "</div><div class='row'>";
					}
					echo "
               
                            <div class='col-md-3 mt-5' >
                                <div class='card' style='width: 18rem;'>
                                    <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                                    <div class='card-body'>
                                    
                                        <p class='card-text'>$product_description</p>
                                        <p class='card-text'>$product_title</p>
                                        <p class='card-text'>$product_price</p>
                                    
                                        <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>add to cart</a>
                                        <a href='index.php' class='btn btn-dark'>Back</a>
                                    </div>
                                </div>
                            </div>
                    
                   ";
					$count++;//increment the counter
				}
				echo "</div>";//close the last div row
			}
		}
	}
	?>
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