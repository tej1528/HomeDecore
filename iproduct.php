<?php
include('./admin/conection.php');
include('function.php');
session_start();


if (isset($_POST['logout'])) {
	session_destroy();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Home Decoration Item Selling</title>
	<!-- Google Font -->
	<link href='https://fonts.googleapis.com/css?family=Lato:400,700,900' rel='stylesheet' type='text/css'>
	<link href='https://fonts.googleapis.com/css?family=Bree+Serif' rel='stylesheet' type='text/css'>

	<!-- all css here -->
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

	<style>
		.product-img {
			margin-top: 27px;
		}
	</style>

</head>

<body>

	<!-- HEADER-AREA START -->
	<?php
	include_once "h1.php";
	?>

	<!-- HEADING-BANNER START -->
	<div class="heading-banner-area overlay-bg">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="heading-banner">
						<div class="heading-banner-title">
							<h2>Product</h2>
						</div>
						<div class="breadcumbs pb-15">
							<ul>
								<li><a href="index.php">Home</a></li>
								<li>Product</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<!-- Tab panes -->
			<div class="tab-content">
				<div class="tab-pane active" id="new-arrivals">
					<div class="row">
						<!-- Single-product start -->
						<div class="col-xl-3 col-lg-4 col-md-6 ">
							<div class="single-product">
								<div class="product-img">
									<a href="fountain.php"><img src="img/fountain2.webp" alt=""
											style="max-width: 400px; max-height: 400px;margin-left:25px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="fountain.php">Fountain</a></h4>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<a href="wallart.php"><img src="img/img7.jpg" alt=""
											style="max-width: 400px; max-height: 400px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="wallart.php">Wall Art</a></h4>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<a href="clock.php"><img src="img/clock.jpg" alt=""
											style="max-width: 400px; max-height: 400px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="clock.php">Clock</a></h4>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<a href="light.php"><img src="img/light4.jpg" alt=""
											style="max-width: 400px; max-height: 400px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="light.php">Light</a></h4>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<a href="mirror.php"><img src="img/b3.jpeg" alt=""
											style="max-width: 400px; max-height: 400px;margin-left:25px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="mirror.php">Mirror</a></h4>
									</div>

								</div>
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<a href="showpiece.php"><img src="img/11.avif" alt=""
											style="max-width: 400px; max-height: 400px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="showpiece.php">showpiece</a></h4>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<a href="photoframe.php"><img src="img/photofram.jpg" alt=""
											style="max-width: 400px; max-height: 400px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="photoframe.php">photoframe</a></h4>
									</div>
								</div>
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<a href="wallshelves.php"><img src="img/img8.jpg" alt=""
											style="max-width: 400px; max-height: 400px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="wallshelves.php">Wallshelves</a></h4>
									</div>
								</div>
							</div>
						</div>
						<!-- Single-product end -->
					</div>
				</div>
				<div class="tab-pane" id="best-seller">
					<div class="row">
						<!-- Single-product start -->
						<div class="col-xl-3 col-lg-4 col-md-6">
							<div class="single-product">
								<div class="product-img">
									<span class="pro-label new-label">new</span>
									<span class="pro-price-2">$ 56.20</span>
									<a href="single-product.html"><img src="img/product/8.jpg" alt=""
											style="max-width: 400px; max-height: 400px;" /></a>
								</div>
								<div class="product-info clearfix text-center">
									<div class="fix">
										<h4 class="post-title"><a href="#">dummy Product name</a></h4>
									</div>
									<div class="fix">
										<span class="pro-rating">
											<a href="#"><i class="zmdi zmdi-star"></i></a>
											<a href="#"><i class="zmdi zmdi-star"></i></a>
											<a href="#"><i class="zmdi zmdi-star"></i></a>
											<a href="#"><i class="zmdi zmdi-star-half"></i></a>
											<a href="#"><i class="zmdi zmdi-star-half"></i></a>
										</span>
									</div>
									<div class="product-action clearfix">
										<a href="wishlist.html" data-bs-toggle="tooltip" data-placement="top"
											title="Wishlist"><i class="zmdi zmdi-favorite-outline"></i></a>
										<a href="#" data-bs-toggle="modal" data-bs-target="#productModal"
											title="Quick View"><i class="zmdi zmdi-zoom-in"></i></a>
										<a href="#" data-bs-toggle="tooltip" data-placement="top" title="Compare"><i
												class="zmdi zmdi-refresh"></i></a>
										<a href="cart.html" data-bs-toggle="tooltip" data-placement="top"
											title="Add To Cart"><i class="zmdi zmdi-shopping-cart-plus"></i></a>
									</div>
								</div>
							</div>
						</div>



						<!--second child-->
						<!-- <nav class="navbarrr navbar-expand-lg">
				<ul class="navbar-nav me-auto d-flex justify-content-between">
					<li class="nav-item">
					 <h6 class="hey m-3 text-dark" style="text-transform:capitalize;">
					Welcome <?php //echo $_SESSION['username']; ?> </h6>                        -->

						<!-- <?php //if (isset($_SESSION['username'])) : ?>
					  <h6 class="hey m-3 text-dark" style="text-transform: capitalize;">
						  Welcome <?php //echo $_SESSION['username']; ?>
					  </h6>
				 <?php // endif; ?>

				<?php //if (!isset($_SESSION['username'])) : ?>
					  <h6 class="hey m-3 text-dark p-2" style="text-transform: capitalize;">
						   
					  </h6>
				<?php //endif; ?> -->
						</li>

						<!-- <li>
					<a class="btn btn-danger m-2 logout" href="#">Logout</a>
					</li> -->
						</ul>
						</nav>
						<!-- third child -->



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