<?php
include('conection.php');
include_once "adminindex.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ Invalid category.");
}

$category_id = intval($_GET['id']);

// Fetch category name
$category = $conn->query("SELECT categories_title FROM categories WHERE categories_id = $category_id")->fetch_assoc();
if (!$category) {
    die("❌ Category not found.");
}

// Fetch products of this category
$products = $conn->query("SELECT * FROM products WHERE categories_id = $category_id ORDER BY product_id DESC");

if (!$products) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($category['categories_title']); ?> - Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <style>
        body {
            background: #fdf6f0;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .product-img {
            height: 220px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #4b6cb7;
        }

        .card-text {
            font-size: 14px;
            color: #555;
        }

        .products-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            margin-left: 180px;
            gap: 1.5rem;
            /* cards વચ્ચે gap */
        }

        .products-row .card {
            flex: 0 0 calc(33.333% - 1.5rem);
            /* 3 cards per row */
            max-width: calc(33.333% - 1.5rem);
        }

        .price {
            font-size: 18px;
            font-weight: bold;
            color: #e57373;
        }

        .btn-custom {
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h2 class="text-center mb-5">
            <i class="las la-tags"></i>
            <?= htmlspecialchars($category['categories_title']); ?> - Products
        </h2>

        <div class="products-row">
            <?php while ($row = $products->fetch_assoc()): ?>
                <div class="card h-100">
                    <img src="<?= !empty($row['product_image1']) ? 'product_images/' . $row['product_image1'] : 'product_images/default.png'; ?>"
                        class="card-img-top product-img" alt="<?= htmlspecialchars($row['product_title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['product_title']); ?></h5>
                        <p class="card-text"><?= htmlspecialchars(substr($row['product_description'], 0, 100)); ?>...</p>
                        <p class="price">₹<?= number_format((float) $row['product_price'], 2); ?></p>
                        <a href="product_detail.php?id=<?= $row['product_id']; ?>"
                            class="btn btn-primary btn-sm btn-custom">🔍 View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </div>
</body>

</html>