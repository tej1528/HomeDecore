<?php
include('./admin/conection.php');
include('function.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=">
  <title>Responsive Contact Us Page</title>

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


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" 
  rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
  crossorigin="anonymous">
  <script src="https://kit.fontawesome.com/c32adfdcda.js" crossorigin="anonymous"></script>
  <style>
  .contact-form {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }

  .contact-form h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #333;
  }

  .input-box {
    margin-bottom: 20px;
  }

  .input-box input,
  .input-box textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    outline: none;
  }

  .input-box input:focus,
  .input-box textarea:focus {
    border-color: #007bff;
  }

  .input-box span {
    color: #777;
    font-size: 14px;
  }

  .input-box input[type="submit"] {
    background-color: gray;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .input-box input[type="submit"]:hover {
    background-color: darkslategray;
    color: white;
  }
</style>

</head>
<body>
 <!--navbar-->
	<!-- HEADER-AREA START -->
 	<!-- HEADER-AREA START -->
	 <header id="sticky-menu" class="header header-2">
				<div class="header-area">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-4 offset-md-4 col-7">
								<div class="logo text-md-center">
									<a href="cart.php"><img src="img/logo/logo.png" alt="" /></a>
								</div>
							</div>
							<div class="col-md-4 col-5">
								<div class="mini-cart text-end">
									<ul>
										<li>
										<form class="d-flex" action="search_product.php" method="get">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                    <input type="submit" value="search" class="btn btn-outline-dark" name="search_data_product">
                  </form>
										</li>
										<li style="margin-left:20px;">
										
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
									<h2>Contact Us</h2>
								</div>
								<div class="breadcumbs pb-15">
									<ul>
										<li><a href="index.php">Home</a></li>
										<li>Contact us</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
    </div>
  <section>
    
    <div class="container">
      <div class="row">
        
        <div class="contact-form">
          <form action="Contact_usQuery.php" method="post">
            <h2>Send Message</h2>
            <div class="input-box">
                <span>Full Name</span>
                <input type="text" required="true" name="Name">
            </div>
            
            <div class="input-box">
                <span>Mobile-No</span>
                <input type="text" required="true" name="Mobile_no">
            </div>

            <div class="input-box">
                <span>Destination Place</span>
                <input type="text" required="true" name="Place">
            </div>
            
            <div class="input-box">
                <span> Type your Message...</span>
                <textarea required="true" name="Message"></textarea>
            </div>
            
            <div class="input-box">
              <input type="submit" name="ContactData" value="Send">
        <!-- <button type="submit" name="ContactData" >Confirm Payment</button> -->

            </div>
          </form>
        </div>
        
      </div>
    </div>
  </section>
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

