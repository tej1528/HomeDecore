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
    <!--bootstrap link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" 
    rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
    crossorigin="anonymous">
    <!--font awesome link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" 
    integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- google font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100&display=swap" rel="stylesheet">

    <!-- animation link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!--CSS File-->
    <!-- <link rel="stylesheet" href="style.css"> -->

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            font-size: 16px;
            font-weight: 400;
        }
        .logo{
            width: 6%;
            height: 6%;
        }
        .navbarrr{
            background-color: #dadbd9;
        }
    </style>

</head>
<body>
     <!--navbar-->
     <div class="container-fuild p-0">
            <!--first child-->
            <nav class="navbar navbar-expand-lg navbar-light " style="background-color:white;">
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
                      <a class="nav-link" href="about.php">About us</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-plus" style="color: #271f51;"></i>
                      <sup> <?php cart_item();?> </sup></a>
                    </li>
                  </ul>   
                  <form class="d-flex" action="#" method="get">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                    <input type="submit" value="search" class="btn btn-outline-dark" name="search_data_product">
                  </form>
                </div>
              </div>
            </nav>
            <!--second child-->
                <nav class="navbarrr navbar-expand-lg">
                <ul class="navbar-nav me-auto d-flex justify-content-between">
                    <li class="nav-item">
                    <h6 class="hey m-3 text-dark" style="text-transform:capitalize;">
                    Welcome  </h6>                       
                    </li> 
                    <li>
                    <a class="btn btn-danger m-2 logout" href="#">Logout</a>
                    </li>
                </ul>
                </nav>
            <!-- third child -->
    </div>
</body>
</html>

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
    

  <!-- bootstrap link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" 
  rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
  crossorigin="anonymous">

  <!--font awesome link-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" 
  integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
   crossorigin="anonymous" referrerpolicy="no-referrer" />
 
   <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            font-size: 16px;
            font-weight: 400;
        }
        .logo{
            width: 6%;
            height: 6%;
        }
        .navbarrr{
            background-color: #dadbd9;
        }
        .py-100{
            padding-top: 50px;
            padding-bottom: 50px;
        }
        .container{
                    
            margin-top :30px ;
            margin-bottom :30px ;
                    
        }
    </style>
</head>
<body>

 <!--navbar-->
 <div class="container-fuild p-0 " style="margin-top: 100px;">
            <!--first child-->
            <nav class="navbar navbar-expand-lg navbar-light fixed-top " style="background-color:white;">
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
                      <sup> <?php cart_item();?> </sup></a>
                    </li>
                  </ul>   
                  <!-- <form class="d-flex" action="#" method="get">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                    <input type="submit" value="search" class="btn btn-outline-dark" name="search_data_product">
                  </form> -->
                </div>
              </div>
            </nav>
            <!--second child-->
                <!-- <nav class="navbarrr navbar-expand-lg">
                <ul class="navbar-nav me-auto d-flex justify-content-between">
                    <li class="nav-item">
                    <h6 class="hey m-3 text-dark p-2" style="text-transform:capitalize;">
                      </h6>                       
                    </li> 
                    <!-- <li>
                    <a class="btn btn-danger m-2 logout" href="#">Logout</a>
                    </li> -->
                </ul>
                </nav> -->
            <!-- third child -->
<!--images-->
<div class="row" style="margin-left: 50px;">
    <div class="col-md-13">
        <div class="row">

        <!--fetch product in page-->
        <?php
$select_query = "select * from `products` where categories_id='7' order by rand() limit 0,16";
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
                    
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-dark' style='margin-right: 5px;'>Add to Cart</a>";

    if (!isset($_SESSION['username'])) {
        echo "<a href='./users_area/user_login.php?add_to_cart=$product_id' class='btn btn-dark' style='margin-right: 5px;'>Buy Now</a>";
    } else {
        echo "<a href='./users_area/payment.php?add_to_cart=$product_id' class='btn btn-dark' style='margin-right: 5px;'>Buy Now</a>";
    }

    echo "
                </div>
            </div>
        </div>";
}
?>

        
        </div>
    </div>
</div>
</body>
</html>


<!--call the ip address function-->
<?php
  getIPAddress();
  buyproduct();
?>