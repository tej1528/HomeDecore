<?php
session_start();
include_once("admin/conection.php");

if (!isset($_SESSION['user_id']) || !isset($_GET['invoice'])) {
    die("Unauthorized access");
}

$invoice_no = $_GET['invoice'];
$user_id = $_SESSION['user_id'];

// Fetch order to verify user owns it
$sql = "SELECT * FROM orders WHERE invoice_no=? AND user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $invoice_no, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order)
    die("Invoice not found!");

// Build file path
$files = glob(__DIR__ . "/invoice/{$invoice_no}*.pdf");
if (count($files) > 0) {
    $pdfPath = $files[0];
} else {
    die("Invoice PDF not found!");
}



// Check if file exists
if (!file_exists($pdfPath)) {
    die("Invoice PDF not found on server!");
}

// Open the PDF in browser
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"" . basename($pdfPath) . "\"");
header("Content-Length: " . filesize($pdfPath));
readfile($pdfPath);
exit();
