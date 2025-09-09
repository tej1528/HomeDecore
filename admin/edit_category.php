<?php
include('conection.php');
include_once "adminindex.php";

// ===== CHECK PRODUCT ID =====
if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$id = intval($_GET['id']);

// ===== FETCH PRODUCT =====
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<div class='alert alert-danger text-center'>❌ Product not found!</div>";
    exit();
}

// ===== UPDATE PRODUCT =====
if (isset($_POST['update_product'])) {
    $title = trim($_POST['title']);
    $price = trim($_POST['price']);
    $desc = trim($_POST['description']);
    $status = $_POST['status'];
    $stock_status = $_POST['stock_status'];

    // Handle Image Upload
    $product_image1 = $product['product_image1']; // keep old if not updated
    if (!empty($_FILES['product_image1']['name'])) {
        $product_image1 = time() . "_" . basename($_FILES['product_image1']['name']);
        move_uploaded_file($_FILES['product_image1']['tmp_name'], "product_images/" . $product_image1);
    }

    $stmt = $conn->prepare("UPDATE products 
        SET product_title=?, product_description=?, product_price=?, status=?, stock_status=?, product_image1=? 
        WHERE product_id=?");
    $stmt->bind_param("ssssssi", $title, $desc, $price, $status, $stock_status, $product_image1, $id);
    $stmt->execute();

    echo "<script>alert('✅ Product Updated Successfully!'); window.location.href='manage_products.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: #fff;
            font-weight: 600;
        }

        label {
            font-weight: 600;
            color: #333;
        }

        .btn-custom {
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
        }
    </style>
</head>

<body>
    <div class="container my-5" style="margin-left:200px;">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-pencil-square"></i> ✏ Edit Product</h4>
            </div>
            <div class="card-body p-4">

                <form method="POST" enctype="multipart/form-data" class="row g-3">

                    <!-- Title -->
                    <div class="col-md-6">
                        <label>Title</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($product['product_title']); ?>"
                            class="form-control" required>
                    </div>

                    <!-- Price -->
                    <div class="col-md-6">
                        <label>Price</label>
                        <input type="text" name="price" value="<?= htmlspecialchars($product['product_price']); ?>"
                            class="form-control" required>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label>Description</label>
                        <textarea name="description" rows="3"
                            class="form-control"><?= htmlspecialchars($product['product_description']); ?></textarea>
                    </div>

                    <!-- Current Image -->
                    <div class="col-md-6">
                        <label>Current Image</label><br>
                        <img src="product_images/<?= htmlspecialchars($product['product_image1']); ?>"
                            alt="Product Image" width="150" class="rounded shadow-sm">
                    </div>

                    <!-- Upload New Image -->
                    <div class="col-md-6">
                        <label>Change Image</label>
                        <input type="file" name="product_image1" class="form-control">
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Active" <?= ($product['status'] == 'Active') ? 'selected' : ''; ?>>Active
                            </option>
                            <option value="Inactive" <?= ($product['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive
                            </option>
                        </select>
                    </div>

                    <!-- Stock Status -->
                    <div class="col-md-6">
                        <label>Stock Status</label>
                        <select name="stock_status" class="form-control">
                            <option value="In Stock" <?= ($product['stock_status'] == 'In Stock') ? 'selected' : ''; ?>>In
                                Stock</option>
                            <option value="Out of Stock" <?= ($product['stock_status'] == 'Out of Stock') ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 mt-3">
                        <button type="submit" name="update_product" class="btn btn-success btn-custom">💾
                            Update</button>
                        <a href="manage_products.php" class="btn btn-secondary btn-custom">⬅ Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>

</html>