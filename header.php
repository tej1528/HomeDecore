<? include("function.php"); ?>
<style>
	/* Transparent Header */
	header.header {
		background: rgba(238, 238, 238, 0.9) !important;
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		z-index: 1000;
	}

	header.header .main-menu ul li a,
	header.header .mini-cart a,
	header.header .logo img {
		color: #fff !important;
	}

	header.header.sticky {
		background: rgba(238, 238, 238, 0.9) !important;
		transition: all 0.3s ease-in-out;
	}

	/* Make main menu same as submenu (black with blur) */
	/* Main Menu & Submenu Unified Style */
	.main-menu,
	.sub-menu {
		background: rgba(0, 0, 0, 0.7) !important;
		/* transparent black */
		backdrop-filter: blur(5px);
		transition: all 0.3s ease-in-out;
	}

	/* Links inside menu/submenu */
	/* Main Menu & Submenu Unified Style */
	.main-menu,
	.sub-menu {
		background: rgba(0, 0, 0, 0.7) !important;
		/* transparent black */
		backdrop-filter: blur(5px);
		transition: all 0.3s ease-in-out;
	}

	/* Links inside menu/submenu */
	.main-menu ul li a,
	.sub-menu ul li a {
		color: #fff !important;
		transition: color 0.3s ease;
	}

	.main-menu ul li a:hover,
	.sub-menu ul li a:hover {
		color: #ffcc00 !important;
	}

	/* Sticky main menu */
	.main-menu.sticky {
		background: rgba(0, 0, 0, 0.7) !important;
		backdrop-filter: blur(5px);
	}

	.main-menu.sticky ul li a {
		color: #fff !important;
	}
</style>

<!-- HEADER-AREA START -->
<header id="sticky-menu" class="header header-2" style="height:100px;">

	<div class="header-area" style="height:80px;">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-4 offset-md-4 col-7">
					<div class="logo text-md-center">
						<a href="index.php"><img src="img/logo/pstlog5.png" alt=""
								style="width:80px; height:auto;" /></a>
					</div>

				</div>

				<div class="col-md-4 col-5">
					<div class="mini-cart text-end">
						<ul>
							<!-- SEARCH BAR -->
							<li>
								<form class="d-flex" action="search_product.php" method="get">
									<input class="form-control me-2" type="search" placeholder="Search"
										aria-label="Search" name="search_data">
									<input type="submit" value="search" class="btn btn-outline-dark"
										name="search_data_product">
								</form>
							</li>

							<!-- CART -->
							<li style="margin-left:40px;">
								<a class="cart-icon" href="cart.php">
									<i class="zmdi zmdi-shopping-cart" style="color:black; font-size:18px;"></i>
									<span><?php cart_item(); ?> </span>
								</a>

								<div class="mini-cart-brief text-left">
									<div class="all-cart-product clearfix">
										<div class="single-cart clearfix">
											<div class="d-flex flex-row justify-content-between p-3 adiv text-white">
												<i class="fas fa-chevron-left"></i>
												<span class="pb-3">You have in your shopping bag</span>
												<i class="fas fa-times"></i>
											</div>

											<?php
											if (isset($_SESSION['username'])):
												$total_price = 0;
												$username = $_SESSION['username'];

												// Get user_id from users table
												$get_user = "SELECT user_id FROM `usertbl` WHERE username='$username' LIMIT 1";
												$run_user = mysqli_query($conn, $get_user);
												$row_user = mysqli_fetch_assoc($run_user);
												$user_id = $row_user['user_id'];

												// Get cart items for this user_id
												$cart_query = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
												$result = mysqli_query($conn, $cart_query);
												$result_count = mysqli_num_rows($result);

												if ($result_count > 0) {
													while ($row = mysqli_fetch_array($result)) {
														$product_id = $row['product_id'];
														$select_products = "SELECT * FROM `products` WHERE product_id='$product_id'";
														$result_products = mysqli_query($conn, $select_products);

														while ($row_product_price = mysqli_fetch_array($result_products)) {
															$product_price = (int) str_replace("Rs.", "", $row_product_price['product_price']);
															$price_table = $row_product_price['product_price'];
															$product_title = $row_product_price['product_title'];
															$product_image1 = $row_product_price['product_image1'];
															$total_price += $product_price;
															?>
															<tr>
																<hr>
																<td><?php echo $product_title ?></td>
																<td><img src="./img/<?php echo $product_image1 ?>" class="cart_img">
																</td>
																<td><?php echo $price_table ?></td>
															</tr>
															<?php
														}
													}
												} else {
													echo "<h4 class='text-danger-center' style='margin-right:70px;margin-top:40px;'>Cart is Empty...</h4>";
												}
											endif;

											if (!isset($_SESSION['username'])) {
												echo "<h4 class='text-danger-center' style='margin-right:60px; margin-top:30px;'>Cart is Empty...</h4>";
											}
											?>
										</div>
									</div>

									<div class="cart-bottom clearfix">
										<a href="cart.php" class="button-one floatleft text-uppercase"
											data-text="View cart">View cart</a>
										<a href="index.php" class="button-one floatright text-uppercase"
											data-text="Check out">Back</a>
									</div>
								</div>
							</li>

							<!-- FEEDBACK -->
							<li>
								<a href="FeedBack.php" class="feedback-link" data-bs-toggle="tooltip"
									data-placement="top" title="Feedback" style="color:black;">
									<i class="zmdi zmdi-comment-alt" style="color:black; font-size:18px;"></i>
								</a>
							</li>

							<!-- PROFILE -->
							<li>
								<?php if (isset($_SESSION['username'])): ?>
									<a href="./users_area/tmplogin.php">
										<img src="./img/login-avatar.png" alt="" class="logo2">
									</a>
								<?php endif; ?>
							</li>

							<!-- ORDERS -->
							<li>
								<?php if (isset($_SESSION['username'])): ?>
									<a href="Showall_order.php">
										<img src="./img/Order.png" alt="" class="logo2">
									</a>
								<?php endif; ?>
							</li>

							<!-- LOGOUT -->
							<li>
								<?php if (isset($_SESSION['username'])): ?>
									<form method="post" class="logoutbtn">
										<button name="logout" class="btn btn-danger m-2 logout">Logout</button>
									</form>
								<?php endif; ?>
							</li>

							<!-- LOGIN (if not logged in) -->
							<li>
								<?php if (!isset($_SESSION['username'])): ?>
									<a href="./logindetail/log.php">
										<img src="./img/login-avatar.png" alt="" class="logo2">
									</a>
								<?php endif; ?>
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
	<div class="main-menu d-none d-md-block">
		<nav>
			<ul>
				<li><a href="index.php">home</a></li>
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
				<li><a href="FeedBack.php">FeedBack</a></li>
				<li><a href="cart.php">Cart</a></li>
			</ul>
		</nav>
	</div>
	<!-- MAIN-MENU END -->
</header>

<script>
	window.addEventListener("scroll", function () {
		const header = document.querySelector("header.header");
		const sidebar = document.querySelector(".main-menu");
		if (window.scrollY > 50) {
			header.classList.add("sticky");
			sidebar.classList.add("sticky");
		} else {
			header.classList.remove("sticky");
			sidebar.classList.remove("sticky");
		}
	});
</script>