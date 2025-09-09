<?php
// -----------------------------
// CART FUNCTIONS (USER BASED)
// -----------------------------

// ✅ ADD TO CART (GET METHOD)
if (!function_exists('cart')) {
    function cart()
    {
        global $conn;

        if (isset($_GET['add_to_cart'])) {
            $product_id = intval($_GET['add_to_cart']);
            $qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;

            if ($qty < 1)
                $qty = 1;

            // ✅ check login
            if (!isset($_SESSION['user_id'])) {
                echo "<script>alert('Please login to add items in cart');</script>";
                echo "<script>window.open('login.php','_self');</script>";
                exit();
            }

            $user_id = $_SESSION['user_id'];

            // ✅ check if product already in cart
            $select_query = "SELECT * FROM cart_details 
                             WHERE product_id=$product_id AND user_id=$user_id";
            $result = mysqli_query($conn, $select_query);

            if (mysqli_num_rows($result) > 0) {
                // update qty
                $update_query = "UPDATE cart_details 
                                 SET quantity = quantity + $qty 
                                 WHERE product_id=$product_id AND user_id=$user_id";
                mysqli_query($conn, $update_query);
            } else {
                // insert new
                $insert_query = "INSERT INTO cart_details (user_id, product_id, quantity) 
                                 VALUES ($user_id, $product_id, $qty)";
                mysqli_query($conn, $insert_query);
            }

            // refresh to avoid duplicate add
            echo "<script>window.open('cart.php','_self')</script>";
        }
    }
}

// ✅ DIRECT BUY FUNCTION
if (!function_exists('buyproduct')) {
    function buyproduct()
    {
        global $conn;

        if (isset($_GET['buy'])) {
            if (!isset($_SESSION['user_id'])) {
                echo "<script>alert('Please login to continue')</script>";
                echo "<script>window.open('login.php','_self')</script>";
                return;
            }

            $user_id = $_SESSION['user_id'];
            $get_product_id = intval($_GET['buy']);

            // check if already in cart
            $select_query = "SELECT * FROM cart_details 
                             WHERE product_id='$get_product_id' AND user_id='$user_id'";
            $result_query = mysqli_query($conn, $select_query);

            if (mysqli_num_rows($result_query) > 0) {
                echo "<script>alert('This item is already in your cart')</script>";
            } else {
                $insert_query = "INSERT INTO cart_details (user_id, product_id, quantity) 
                                 VALUES ('$user_id', '$get_product_id', 1)";
                mysqli_query($conn, $insert_query);
                echo "<script>alert('Continue to checkout')</script>";
                echo "<script>window.open('cart.php','_self')</script>";
            }
        }
    }
}

// ✅ CART ITEM COUNT

function cart_item()
{
    global $conn;

    if (!isset($_SESSION['user_id'])) {
        return 0;
    }

    $user_id = $_SESSION['user_id'];
    $query = "SELECT SUM(quantity) as total_items FROM cart_details WHERE user_id='$user_id'";
    $result = mysqli_query($conn, $query);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['total_items'] ? $row['total_items'] : 0;
    }
    return 0;
}






// ✅ TOTAL CART PRICE
// ✅ TOTAL CART PRICE
if (!function_exists('total_cart_price')) {
    function total_cart_price()
    {
        global $conn;

        if (!isset($_SESSION['user_id'])) {
            echo 0;
            return;
        }

        $user_id = $_SESSION['user_id'];
        $total_price = 0;

        $cart_query = "SELECT c.quantity, p.product_price 
                       FROM cart_details c 
                       JOIN products p ON c.product_id = p.product_id 
                       WHERE c.user_id='$user_id'";
        $result = mysqli_query($conn, $cart_query);

        while ($row = mysqli_fetch_assoc($result)) {
            $price = (float) $row['product_price']; // convert to float
            $qty = (int) $row['quantity'];       // convert to int

            $total_price += $price * $qty;
        }

        echo $total_price;
    }
}


// ✅ ADD TO CART (POST METHOD)
if (!function_exists('add_to_cart')) {
    function add_to_cart()
    {
        global $conn;

        if (isset($_POST['add_to_cart'])) {
            if (!isset($_SESSION['user_id'])) {
                echo "<script>alert('Please login first');</script>";
                echo "<script>window.location.href='login.php';</script>";
                exit();
            }

            $product_id = intval($_POST['product_id']);
            $quantity = intval($_POST['quantity']);
            if ($quantity < 1)
                $quantity = 1;

            $user_id = $_SESSION['user_id'];

            // check if already in cart
            $check_query = "SELECT * FROM cart_details 
                            WHERE product_id='$product_id' AND user_id='$user_id'";
            $result = mysqli_query($conn, $check_query);

            if (mysqli_num_rows($result) > 0) {
                // update qty
                $update_query = "UPDATE cart_details 
                                 SET quantity = quantity + $quantity 
                                 WHERE product_id='$product_id' AND user_id='$user_id'";
                mysqli_query($conn, $update_query);
            } else {
                // insert new
                $insert_query = "INSERT INTO cart_details (user_id, product_id, quantity) 
                                 VALUES ('$user_id','$product_id','$quantity')";
                mysqli_query($conn, $insert_query);
            }

            echo "<script>alert('Product added to cart!');</script>";
            echo "<script>window.location.href='cart.php';</script>";
        }
    }
}
?>