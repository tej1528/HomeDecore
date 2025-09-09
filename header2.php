<header id="sticky-menu" class="header header-2">
    <div class="header-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4 offset-md-4 col-7">
                    <div class="logo text-md-center">
                        <a href="index.php"><img src="img/logo/pstlog2.png" alt="" /></a>
                    </div>
                </div>
                <div class="col-md-4 col-5">
                    <div class="mini-cart text-end">
                        <ul>
                            <li>
                                <form class="d-flex" action="search_product.php" method="get">
                                    <input class="form-control me-2" type="search" placeholder="Search"
                                        aria-label="Search" name="search_data">
                                    <input type="submit" value="search" class="btn btn-outline-dark"
                                        name="search_data_product">
                                </form>
                            </li>
                            <li style="margin-left:20px;">

                                <a class="cart-icon" href="cart.php">

                                    <i class="zmdi zmdi-shopping-cart"></i>
                                    <span><?php cart_item(); ?> </span>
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