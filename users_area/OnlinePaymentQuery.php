<?php
include('../admin/conection.php');
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../dompdf/autoload.inc.php';

if (isset($_POST['placeorder'])) {
  $user_id = $_POST['user_id'];
  $name = $_SESSION['username'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
  $pincode = $_POST['pincode'];
  $payment_mode = $_POST['payment_mode'];

  $tracking_no = "TRK" . rand(10000, 99999);
  $invoice_no = "INV" . date("YmdHis");

  // Calculate total price
  $cart_query = "SELECT c.*, p.product_title, p.product_price, p.product_image1 
                   FROM cart_details c 
                   JOIN products p ON c.product_id = p.product_id 
                   WHERE c.user_id='$user_id'";
  $cart_result = mysqli_query($conn, $cart_query);

  $total_price = 0;
  $cart_items = [];
  while ($row = mysqli_fetch_assoc($cart_result)) {
    $price = (float) str_replace("Rs.", "", $row['product_price']);
    $qty = $row['quantity'];
    $line_total = $price * $qty;
    $total_price += $line_total;
    $cart_items[] = [
      'product_name' => $row['product_title'],
      'product_image' => $row['product_image1'],
      'price' => $price,
      'quantity' => $qty,
      'line_total' => $line_total
    ];
  }

  // Insert order
  $insert_order = "INSERT INTO orders
        (user_id,name,email,phone,address,pincode,total_price,payment_mode,tracking_no,invoice_no,status,created_at)
        VALUES
        ('$user_id','$name','$email','$phone','$address','$pincode','$total_price','$payment_mode','$tracking_no','$invoice_no','Paid',NOW())";

  if (mysqli_query($conn, $insert_order)) {
    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach ($cart_items as $item) {
      $product_name = $item['product_name'];
      $product_image = $item['product_image'];
      $price = $item['price'];
      $qty = $item['quantity'];
      $line_total = $item['line_total'];

      mysqli_query($conn, "INSERT INTO order_items 
                (order_id,invoice_no,product_name,product_image,price,quantity)
                VALUES
                ('$order_id','$invoice_no','$product_name','$product_image','$price','$qty')");
    }

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart_details WHERE user_id='$user_id'");

    // Generate PDF Invoice
    ob_start();
    $_GET['invoice'] = $invoice_no;
    include('invoice_template.php');
    $invoice_html = ob_get_clean();

    $dompdf = new Dompdf();
    $dompdf->loadHtml($invoice_html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $pdfOutput = $dompdf->output();

    // Send Email
    $mail = new PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'psthomedecor@gmail.com';
      $mail->Password = 'jfwzcltywssaoiqt'; // Gmail App Password
      $mail->SMTPSecure = 'tls';
      $mail->Port = 587;

      $mail->setFrom('psthomedecor@gmail.com', 'PST Home Decor');
      $mail->addAddress($email, $name);

      $mail->isHTML(true);
      $mail->Subject = "Invoice - $invoice_no";
      $mail->Body = "Dear $name,<br><br>Your payment has been received.<br>
            Please find the invoice attached.<br><br>Regards,<br>PST Home Decor";

      $mail->addStringAttachment($pdfOutput, "Invoice-$invoice_no.pdf");
      $mail->send();
    } catch (Exception $e) {
      error_log("Mail Error: {$mail->ErrorInfo}");
    }

    header("Location: invoice.php?invoice=$invoice_no");
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>