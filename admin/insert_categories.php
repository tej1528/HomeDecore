<?php
include('conection.php');
include_once "adminindex.php";
// ===== ADD CATEGORY =====
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (categories_title) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
}

// ===== FETCH CATEGORIES =====
$result = $conn->query("SELECT * FROM categories ORDER BY categories_id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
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
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;

        }



        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .bg-add {
            background: linear-gradient(180deg, #4f9178ff, #ffd3b6);
            color: #fff;
        }

        .bg-update {
            background: linear-gradient(135deg, #ffb88c, #de6262);
            color: #fff;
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

        .table-responsive {
            overflow: hidden;
            border-radius: 15px;
        }

        .table {
            border-radius: 12px;
            margin-top: 20px;
            background: #fff;
            transition: all 0.3s ease;
        }

        .table thead {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            transform: translateX(5px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .table tbody tr td:nth-child(2) {
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .table tbody tr:hover td:nth-child(2) {
            color: #764ba2;
            transform: scale(1.05);
        }

        input.form-control {
            border-radius: 12px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        input.form-control:focus {
            border-color: #38f9d7;
            box-shadow: 0 0 0 0.2rem rgba(56, 249, 215, 0.25);
        }

        .update-section {
            margin-top: 25px;
            margin-bottom: 25px;
        }

        h4 i {
            margin-right: 8px;
        }
    </style>
</head>

<body>
    <div class="container my-5">

        <!-- Add Category -->
        <div class="card bg-add p-4 shadow-lg" style="margin-left: 130px; width: 99%;">
            <h4><i class="las la-plus-circle"></i> Add New Category</h4>
            <form method="POST" class="row g-3 mt-3">
                <div class="col-md-9">
                    <input type="text" name="name" class="form-control" placeholder="Enter category name" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="add_category" class="btn btn-light w-100 btn-custom">➕ Add
                        Category</button>
                </div>
            </form>
        </div>

        <!-- Category List -->
        <!-- Category List -->
        <div class="card p-4 shadow-lg" style="margin-left: 130px; width: 99%;">
            <h4><i class="las la-list"></i> Categories List</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['categories_id']; ?></td>
                                <td>
                                    <a href="category_products.php?id=<?= $row['categories_id']; ?>">
                                        <?= htmlspecialchars($row['categories_title']); ?>
                                    </a>
                                </td>

                                <td>
                                    <a href="edit_category.php?id=<?= $row['categories_id']; ?>"
                                        class="btn btn-warning btn-sm btn-custom">✏ Edit</a>

                                    <a href="?delete=<?= $row['categories_id']; ?>"
                                        onclick="return confirm('Are you sure?')"
                                        class="btn btn-danger btn-sm btn-custom">🗑 Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>


    </div>
</body>

</html>