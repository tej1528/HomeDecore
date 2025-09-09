<?php
include('../admin/conection.php');
session_start();

// Fetch COD orders
$cod_orders = mysqli_query($conn, "SELECT * FROM orders WHERE payment_mode='COD' ORDER BY created_at DESC");

// Fetch Online orders
$online_orders = mysqli_query($conn, "SELECT * FROM orders WHERE payment_mode!='COD' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }

        .container {
            margin-top: 50px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .table th {
            background: #343a40;
            color: white;
        }

        .btn-view {
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="mb-4 text-center">All Invoices</h2>

        <!-- COD Orders -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">COD Orders</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total</th>
                            <th>Payment Mode</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($cod_orders)) { ?>
                            <tr>
                                <td><?php echo $row['invoice_no']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td>Rs. <?php echo $row['total_price']; ?></td>
                                <td><?php echo $row['payment_mode']; ?></td>
                                <td><?php echo $row['status']; ?></td>
                                <td><?php echo date("d-m-Y", strtotime($row['created_at'])); ?></td>
                                <td><a href="invoice.php?invoice=<?php echo $row['invoice_no']; ?>"
                                        class="btn btn-sm btn-success btn-view">View Invoice</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Online Orders -->
        <div class="card">
            <div class="card-header bg-success text-white">Online Payment Orders</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total</th>
                            <th>Payment Mode</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($online_orders)) { ?>
                            <tr>
                                <td><?php echo $row['invoice_no']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td>Rs. <?php echo $row['total_price']; ?></td>
                                <td><?php echo $row['payment_mode']; ?></td>
                                <td><?php echo $row['status']; ?></td>
                                <td><?php echo date("d-m-Y", strtotime($row['created_at'])); ?></td>
                                <td><a href="invoice.php?invoice=<?php echo $row['invoice_no']; ?>"
                                        class="btn btn-sm btn-success btn-view">View Invoice</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>