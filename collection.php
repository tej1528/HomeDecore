<?php
 include('./admin/conection.php');
 include('function.php');
 session_start();
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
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
        
    </style>
</head>
<body>

			<!-- HEADER-AREA START -->
			<header id="sticky-menu" class="header header-2">
				<div class="header-area">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-4 offset-md-4 col-7">
								<div class="logo text-md-center">
									<a href="index.php"><img src="img/logo/logo.png" alt="" /></a>
								</div>
							</div>
							<div class="col-md-4 col-5">
								<div class="mini-cart text-end">
									<ul>
										<li>
											<a class="cart-icon" href="cart.php">
												<i class="zmdi zmdi-shopping-cart"></i>
												<span><?php cart_item();?> </span>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- MAIN-MENU START -->
				<div class="menu-toggle menu-toggle-2 hamburger hamburger--emphatic d-none d-md-block">
					<div class="hamburger-box">
						<div class="hamburger-inner"></div>
					</div>
				</div>
				<div class="main-menu  d-none d-md-block">
					<nav>
						<ul>
							<li><a href="index.php">home</a>
							</li>
							<li><a href="iproduct.php">products</a>
							</li>
							<li><a href="Contact_us.php">contact</a></li>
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
									<h2>Product</h2>
								</div>
								<div class="breadcumbs pb-15">
									<ul>
										<li><a href="index.php">Home</a></li>
										<li>All Offer Product</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
    </div>
<!--navbar-->
<!-- <div class="container-fuild p-0" style="margin-top: 70px;">
            <!--first child-->
            <!-- <nav class="navbar navbar-expand-lg navbar-light fixed-top " style="background-color:white;">
              <div class="container-fluid">
                <img src="./img/logo.jpg" alt="" class="logo">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                  <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                      <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="iproduct.php">Products</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="collection.php">Collection</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="Contact_us.php">Contact us</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-plus" style="color: #271f51;"></i>
                      <sup> <?php cart_item();?>  </sup></a>
                    </li>
                  </ul>    --> 
                  <!-- <form class="d-flex" action="#" method="get">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                    <input type="submit" value="search" class="btn btn-outline-dark" name="search_data_product">
                  </form> -->
                <!-- </div>
              </div>
            </nav> -->
            <!--second child-->
                <!-- <nav class="navbarrr navbar-expand-lg">
                <ul class="navbar-nav me-auto d-flex justify-content-between">
                    <li class="nav-item">
                    <h6 class="hey m-3 text-dark p-2" style="text-transform:capitalize;">
                      </h6>                       
                    </li> 
                     <li>
                    <a class="btn btn-danger m-2 logout" href="#">Logout</a>
                    </li> -->
                </ul>
                </nav> 

                <!-- third child -->
<!--images-->
<div class="im">
<div class="row" style="margin-left: 50px;">
    <div class="col-md-13">
        <div class="row">
        <?php
    $select_query = "select * from `products` where categories_id='9' order by rand() limit 0,16";
    $result = mysqli_query($conn, $select_query);

    while ($row = mysqli_fetch_assoc($result)) {
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1 = $row['product_image1'];
        $product_price = $row['product_price'];
        $categories_id = $row['categories_id'];
        $product_keyword = $row['product_keyword'];

        echo "<div class='col-md-3 mt-5'>
            <div class='card' style='width: 18rem;'>
                <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text'>$product_title</p>
                    <p class='card-text'>$product_price</p>
                    
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to Cart</a>
                    <a href='iproduct.php' class='btn btn-dark'>Back</a>
                    </div>
                </div>
            </div>";
    }
?>

        </div>
    </div>
</div>
</div>
<!-- all js here -->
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
<!-- 
<?php
// if (isset($_GET['buy'])) {
//   cart1();
// }
// function cart1()
// {
//     if(isset($_GET['buy']))
//     {
//       global $conn;
//       $get_ip_add= getIPAddress(); 
//       $get_product_id=$_GET['add_to_cart'];
//       $select_query="select * from `cart_details` where ip_address='$get_ip_add' and  product_id='$get_product_id'";
//       $result_query=mysqli_query($conn,$select_query);
//       $num_of_rows=mysqli_num_rows($result_query);
//       if($num_of_rows>0)
//       {
//           echo "<script>alert('this item is already add')</script>";
//       }
//       else
//       {
//           $insert_query="insert into `cart_details` (product_id,ip_address,quantity) values ('$get_product_id','$get_ip_add',0)";
//           $result_query=mysqli_query($conn,$insert_query);
//           echo "<script>alert('Continue process')</script>";
//           // echo "<script>window.open('Cont','_self')</script>";
//       }
//     }


?> -->

