<?php
include('conection.php');
include_once "adminindex.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ Invalid request.");
}

$product_id = intval($_GET['id']);

// ===== Fetch product for editing =====
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("❌ Product not found.");
}

// ===== Update product =====
if (isset($_POST['update'])) {
    $title = $_POST['product_title'];
    $desc = $_POST['product_description'];
    $price = $_POST['product_price'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE products 
        SET product_title=?, product_description=?, product_price=?, status=? 
        WHERE product_id=?");
    $stmt->bind_param("ssssi", $title, $desc, $price, $status, $product_id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Product updated successfully!'); window.location.href='product_detail.php?id=$product_id';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Update failed.');</script>";
    }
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
            background: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }

        .content-wrapper {
            margin-left: 240px;
            /* Sidebar space */
            padding: 30px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #4e73df, #36b9cc);
            color: #fff;
            padding: 15px 20px;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        .btn-custom {
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="content-wrapper">
        <div class="card">
            <!-- Header -->
            <div class="card-header">
                <h5>✏ Edit Product</h5>
            </div>

            <!-- Body -->
            <div class="card-body p-4">
                <form method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="product_title"
                            value="<?= htmlspecialchars($product['product_title']); ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Price</label>
                        <input type="text" name="product_price"
                            value="<?= htmlspecialchars($product['product_price']); ?>" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="product_description" class="form-control" rows="3"
                            required><?= htmlspecialchars($product['product_description']); ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active" <?= $product['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?= $product['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" name="update" class="btn btn-success btn-custom">💾 Update</button>
                        <a href="product_detail.php?id=<?= $product['product_id']; ?>"
                            class="btn btn-secondary btn-custom">⬅ Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>