<?php
include('conection.php');
include_once "adminindex.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ Invalid product.");
}

$product_id = intval($_GET['id']);

// ===== Toggle Active/Inactive =====
if (isset($_GET['toggle_status'])) {
    $new_status = ($_GET['toggle_status'] === 'Active') ? 'Active' : 'Inactive';
    $stmt = $conn->prepare("UPDATE products SET status = ? WHERE product_id = ?");
    $stmt->bind_param("si", $new_status, $product_id);
    $stmt->execute();
    echo "<script>alert('✅ Product status updated!'); window.location.href='product_detail.php?id=$product_id';</script>";
    exit;
}

// ===== Toggle Stock / Out of Stock =====
if (isset($_GET['toggle_stock'])) {
    $new_stock = ($_GET['toggle_stock'] === 'In Stock') ? 'In Stock' : 'Out of Stock';
    $stmt = $conn->prepare("UPDATE products SET stock_status = ? WHERE product_id = ?");
    $stmt->bind_param("si", $new_stock, $product_id);
    $stmt->execute();
    echo "<script>alert('✅ Stock status updated!'); window.location.href='product_detail.php?id=$product_id';</script>";
    exit;
}

// ===== Fetch product with category =====
$stmt = $conn->prepare("SELECT p.*, c.categories_title 
                        FROM products p 
                        JOIN categories c ON p.categories_id = c.categories_id 
                        WHERE p.product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("❌ Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #5661b6ff, #f3babaff);
            color: #fff;
            padding: 20px;
        }

        .product-detail-card {
            margin-left: 130px;
            width: 99%;
        }

        .card-header h3 {
            margin: 0;
            font-weight: 700;
        }

        .product-img {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 15px;
            border: 4px solid #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .price {
            font-size: 24px;
            font-weight: bold;
            color: #e63946;
        }

        .details-table th {
            background: #f8f9fa;
            width: 170px;
            color: #495057;
            font-weight: 600;
        }

        .btn-custom {
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="card product-detail-card">

            <!-- Header -->
            <div class="card-header">
                <h3><i class="las la-box"></i> Product Details</h3>
            </div>

            <!-- Content -->
            <div class="card-body p-4">
                <div class="row g-4 align-items-start">
                    <!-- Left: Image -->
                    <div class="col-md-5">
                        <img src="<?= !empty($product['product_image1']) ? 'product_images/' . $product['product_image1'] : 'product_images/default.png'; ?>"
                            alt="<?= htmlspecialchars($product['product_title']); ?>" class="product-img">
                    </div>

                    <!-- Right: Details -->
                    <div class="col-md-7">
                        <table class="table table-bordered details-table">
                            <tr>
                                <th>ID</th>
                                <td><?= $product['product_id']; ?></td>
                            </tr>
                            <tr>
                                <th>Title</th>
                                <td><?= htmlspecialchars($product['product_title']); ?></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td><?= htmlspecialchars($product['categories_title']); ?></td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td><?= nl2br(htmlspecialchars($product['product_description'])); ?></td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td class="price">₹<?= htmlspecialchars($product['product_price']); ?></td>
                            </tr>
                            <tr>
                                <th>Date Added</th>
                                <td><?= $product['date']; ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?= $product['status'] === 'Active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Stock</th>
                                <td>
                                    <?= $product['stock_status'] === 'In Stock' ? '<span class="badge bg-primary">In Stock</span>' : '<span class="badge bg-secondary">Out of Stock</span>'; ?>
                                </td>
                            </tr>
                        </table>

                        <!-- Buttons -->
                        <div class="mt-4">
                            <a href="manage_products.php" class="btn btn-secondary btn-custom">⬅ Back</a>
                            <a href="edit_product.php?id=<?= $product['product_id']; ?>"
                                class="btn btn-warning btn-custom">✏ Edit</a>
                            <a href="delete_product.php?id=<?= $product['product_id']; ?>"
                                onclick="return confirm('Are you sure you want to delete this product?')"
                                class="btn btn-danger btn-custom">🗑 Delete</a>

                            <?php if ($product['status'] === 'Active'): ?>
                                <a href="product_detail.php?id=<?= $product['product_id']; ?>&toggle_status=Inactive"
                                    class="btn btn-outline-warning btn-custom">🚫 Deactivate</a>
                            <?php else: ?>
                                <a href="product_detail.php?id=<?= $product['product_id']; ?>&toggle_status=Active"
                                    class="btn btn-outline-success btn-custom">✅ Activate</a>
                            <?php endif; ?>

                            <?php if ($product['stock_status'] === 'In Stock'): ?>
                                <a href="product_detail.php?id=<?= $product['product_id']; ?>&toggle_stock=Out of Stock"
                                    class="btn btn-outline-secondary btn-custom">📦 Mark Out of Stock</a>
                            <?php else: ?>
                                <a href="product_detail.php?id=<?= $product['product_id']; ?>&toggle_stock=In Stock"
                                    class="btn btn-outline-primary btn-custom">📦 Mark In Stock</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>