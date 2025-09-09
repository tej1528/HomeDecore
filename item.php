<?php
session_start();
include('./admin/conection.php');

// Get product ID
if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    $select_query = "SELECT * FROM `products` WHERE product_id = $product_id LIMIT 1";
    $result = mysqli_query($conn, $select_query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1 = $row['product_image1'];
        $product_price = $row['product_price'];
        $category_id = $row['categories_id'];
    } else {
        die("<h2 class='text-center text-danger'>Product not found</h2>");
    }
} else {
    die("<h2 class='text-center text-danger'>No product selected</h2>");
}

// Handle feedback submission
if (isset($_POST['submit_feedback'])) {
    if (!isset($_SESSION['username'])) {
        echo "<p class='text-danger text-center'>Please login to submit feedback.</p>";
    } else {
        $user_name = $_SESSION['username'];
        $rating = intval($_POST['rating']);
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);

        $insert_feedback = "INSERT INTO `product_feedback` (product_id, user_name, rating, comment) 
                            VALUES ($product_id, '$user_name', $rating, '$comment')";
        mysqli_query($conn, $insert_feedback);
        header("Location: item.php?product_id=$product_id"); // Refresh page after submit
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product_title; ?> - Product Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f2f2f2;
            color: #333;
            font-family: Poppins, sans-serif;
        }

        .breadcrumb-area {
            background: url('img/bg2.jpg') center/cover no-repeat;
            padding: 80px 0;
            text-align: center;
            color: #fff;
        }

        .breadcrumb a {
            color: #ffcc00;
            text-decoration: none;
        }

        .product-detail {
            padding: 60px 0;
        }

        .product-title {
            font-size: 28px;
            font-weight: bold;
        }

        .product-price {
            font-size: 22px;
            color: #ff9900;
            margin: 15px 0;
        }

        .btn-custom {
            border: 1px solid #ff9900;
            color: #ff9900;
            padding: 10px 20px;
            background: transparent;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #ffcc00;
            color: #000;
        }

        .card {
            background: #fff;
            border: none;
            color: #000;
        }

        .card img {
            height: 200px;
            object-fit: cover;
        }

        .star-rating {
            direction: rtl;
            display: inline-block;
            font-size: 30px;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            color: #ccc;
            cursor: pointer;
            transition: 0.2s;
        }

        .star-rating label:hover,
        .star-rating label:hover~label,
        .star-rating input[type="radio"]:checked~label {
            color: #ffcc00;
        }

        .feedback-card {
            background: #fff;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .feedback-card strong {
            color: #ff9900;
        }

        .feedback-card p {
            margin: 5px 0 0 0;
            line-height: 1.4;
        }
    </style>
</head>

<body>

    <section class="breadcrumb-area">
        <h2>Product Detail</h2>
        <nav class="breadcrumb"><a href="index.php">Home</a> / <?php echo $product_title; ?></nav>
    </section>

    <section class="product-detail container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="./admin/product_images/<?php echo $product_image1; ?>" alt="<?php echo $product_title; ?>"
                    class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6">
                <h2 class="product-title"><?php echo $product_title; ?></h2>
                <p class="product-price">₹ <?php echo $product_price; ?></p>
                <div class="product-description">
                    <p><?php echo $product_description; ?></p>
                </div>
                <form action="cart.php" method="get" class="mb-3">
                    <input type="hidden" name="add_to_cart" value="<?php echo $product_id; ?>">
                    <div class="d-flex align-items-center mb-3">
                        <input type="number" name="qty" class="form-control text-center me-2" value="1" min="1"
                            style="width:80px;">
                        <button type="submit" class="btn btn-custom">Add to Cart</button>
                    </div>
                </form>
                <button class="btn btn-custom">Add to Wishlist</button>
            </div>
        </div>
    </section>

    <section class="related container my-5">
        <h3>Related Products</h3>
        <div class="row g-4">
            <?php
            $related_query = "SELECT * FROM `products` WHERE categories_id = $category_id AND product_id != $product_id ORDER BY RAND()";
            $related_result = mysqli_query($conn, $related_query);
            while ($related = mysqli_fetch_assoc($related_result)) {
                $rid = $related['product_id'];
                $rtitle = $related['product_title'];
                $rimage = $related['product_image1'];
                $rprice = $related['product_price'];
                echo "<div class='col-md-3'>
            <div class='card'>
                <img src='admin/product_images/$rimage' class='card-img-top' alt='$rtitle'>
                <div class='card-body'>
                    <h5>$rtitle</h5>
                    <p>₹ $rprice</p>
                    <a href='item.php?product_id=$rid' class='btn btn-custom'>View</a>
                </div>
            </div>
          </div>";
            }
            ?>
        </div>
    </section>

    <!-- Feedback Form -->
    <section class="container my-5">
        <h4>Leave a Review</h4>
        <?php if (isset($_SESSION['username'])): ?>
            <p>Feedback as: <strong><?php echo $_SESSION['username']; ?></strong></p>
            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label">Rating</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5"><label for="star5" title="5 stars">★</label>
                        <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="4 stars">★</label>
                        <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="3 stars">★</label>
                        <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="2 stars">★</label>
                        <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="1 star">★</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="comment" class="form-label">Comment</label>
                    <textarea name="comment" rows="4" class="form-control" required></textarea>
                </div>
                <button type="submit" name="submit_feedback" class="btn btn-custom">Submit Review</button>
            </form>
        <?php else: ?>
            <p class="text-danger">Please <a href="login.php">login</a> to submit feedback.</p>
        <?php endif; ?>
    </section>

    <!-- Display Reviews -->
    <section class="container my-5">
        <h4>Customer Reviews</h4>
        <?php
        $feedback_query = "SELECT * FROM `product_feedback` WHERE product_id = $product_id ORDER BY created_at DESC";
        $feedback_result = mysqli_query($conn, $feedback_query);
        if ($feedback_result && mysqli_num_rows($feedback_result) > 0) {
            while ($fb = mysqli_fetch_assoc($feedback_result)) {
                echo "<div class='feedback-card'><strong>{$fb['user_name']}</strong> - ";
                for ($i = 0; $i < $fb['rating']; $i++)
                    echo "⭐";
                echo "<p>{$fb['comment']}</p></div>";
            }
        } else {
            echo "<p>No reviews yet. Be the first to review!</p>";
        }
        ?>
    </section>

</body>

</html>