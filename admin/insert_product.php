<?php
include('conection.php');
include_once "adminindex.php";
// ===== PAGINATION =====
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// ===== DELETE PRODUCT =====
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM `products` WHERE product_id=$id");
    echo "<script>alert('🗑 Product deleted successfully!'); window.location.href='insert_product.php';</script>";
}

// ===== TOGGLE STATUS =====
if (isset($_GET['toggle_status'])) {
    $id = intval($_GET['toggle_status']);
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM products WHERE product_id=$id"));
    $new_status = ($current['status'] === 'Active') ? 'Inactive' : 'Active';
    mysqli_query($conn, "UPDATE products SET status='$new_status' WHERE product_id=$id");
    echo "<script>alert('✅ Status updated!'); window.location.href='insert_product.php';</script>";
}

// ===== TOGGLE STOCK =====
if (isset($_GET['toggle_stock'])) {
    $id = intval($_GET['toggle_stock']);
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stock_status FROM products WHERE product_id=$id"));
    $new_stock = ($current['stock_status'] === 'In Stock') ? 'Out of Stock' : 'In Stock';
    mysqli_query($conn, "UPDATE products SET stock_status='$new_stock' WHERE product_id=$id");
    echo "<script>alert('📦 Stock status updated!'); window.location.href='insert_product.php';</script>";
}

// ===== FETCH TOTAL PRODUCTS =====
$total_products_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$total_products_row = mysqli_fetch_assoc($total_products_result);
$total_products = $total_products_row['total'];
$total_pages = ceil($total_products / $limit);

// ===== FETCH PRODUCTS =====
$products = mysqli_query($conn, "SELECT p.*, c.categories_title 
FROM products p 
JOIN categories c ON p.categories_id = c.categories_id 
ORDER BY p.product_id DESC 
LIMIT $limit OFFSET $offset");

// ===== FETCH CATEGORIES =====
$categories = mysqli_query($conn, "SELECT * FROM `categories` ORDER BY categories_title ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .table thead {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }

        .table tbody tr:hover {
            background: rgba(118, 75, 162, 0.08);
        }

        .btn-custom {
            border-radius: 12px;
            font-weight: 500;
        }

        .pagination .page-link {
            border-radius: 8px;
            color: #764ba2;
        }

        .pagination .active .page-link {
            background: #764ba2;
            border-color: #764ba2;
            color: #fff;
        }
    </style>
    <script>
        function toggleForm() {
            let f = document.getElementById('insertForm');
            f.style.display = (f.style.display === 'none') ? 'block' : 'none';
        }
    </script>
</head>

<body>



    <!-- Main -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="navbar-custom">
            <h4>Manage Products</h4>
            <div class="user-info"><i class="las la-user-circle"></i> Welcome, Admin</div>
        </div>

        <div class="container-fluid mt-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2><i class="las la-box"></i> Products</h2>
                <button class="btn btn-success btn-custom" onclick="toggleForm()">
                    <i class="las la-plus-circle"></i> Add Product
                </button>
            </div>

            <!-- Insert Product Form -->
            <div class="card p-4 mb-4" id="insertForm" style="display:none;">
                <h4><i class="las la-plus-circle"></i> Insert New Product</h4>
                <form method="POST" enctype="multipart/form-data" class="row g-3 mt-2">
                    <div class="col-md-6">
                        <input type="text" name="product_title" class="form-control" placeholder="Product Title"
                            required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="product_price" class="form-control" placeholder="Price" required>
                    </div>
                    <div class="col-md-12">
                        <textarea name="product_description" class="form-control" placeholder="Product Description"
                            required></textarea>
                    </div>
                    <div class="col-md-6">
                        <select name="product_category" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php while ($row = mysqli_fetch_assoc($categories)) { ?>
                                <option value="<?= $row['categories_id']; ?>">
                                    <?= htmlspecialchars($row['categories_title']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="file" name="product_image1" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <input type="text" name="product_keyword" class="form-control" placeholder="Keyword" required>
                    </div>
                    <div class="col-md-12 text-end">
                        <input type="submit" name="insert_product" class="btn btn-primary btn-custom"
                            value="Insert Product">
                        <button type="button" class="btn btn-secondary btn-custom"
                            onclick="toggleForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Product List -->
            <div class="card p-4">
                <h4><i class="las la-list"></i> Product List</h4>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered text-center align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($products)) { ?>
                                <tr>
                                    <td><?= $row['product_id']; ?></td>
                                    <td><?= htmlspecialchars($row['product_title']); ?></td>
                                    <td><?= htmlspecialchars($row['categories_title']); ?></td>
                                    <td>₹<?= $row['product_price']; ?></td>
                                    <td><img src="./product_images/<?= $row['product_image1']; ?>" width="50"></td>
                                    <td>
                                        <?php if ($row['status'] === 'Active'): ?>
                                            <span class="badge bg-success">Active</span><br>
                                            <a href="?toggle_status=<?= $row['product_id']; ?>"
                                                class="btn btn-sm btn-outline-danger mt-1">Deactivate</a>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span><br>
                                            <a href="?toggle_status=<?= $row['product_id']; ?>"
                                                class="btn btn-sm btn-outline-success mt-1">Activate</a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['stock_status'] === 'In Stock'): ?>
                                            <span class="badge bg-primary">In Stock</span><br>
                                            <a href="?toggle_stock=<?= $row['product_id']; ?>"
                                                class="btn btn-sm btn-outline-secondary mt-1">Out of Stock</a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Out of Stock</span><br>
                                            <a href="?toggle_stock=<?= $row['product_id']; ?>"
                                                class="btn btn-sm btn-outline-primary mt-1">In Stock</a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_product.php?id=<?= $row['product_id']; ?>"
                                            class="btn btn-warning btn-sm">✏ Edit</a>
                                        <a href="?delete=<?= $row['product_id']; ?>"
                                            onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">🗑
                                            Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav>
                    <ul class="pagination justify-content-center mt-3">
                        <?php if ($page > 1): ?>
                            <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a></li>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>">Next</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>

        </div>
    </div>

</body>

</html>