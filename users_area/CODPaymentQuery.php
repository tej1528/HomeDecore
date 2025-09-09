<?php
include('../admin/conection.php');
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../dompdf/autoload.inc.php'; // ✅ include dompdf

if (isset($_POST['placeorderbtn'])) {
    $user_id = $_SESSION['user_id'];
    $name = $_SESSION['username'];

    // form data
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];

    // generate ids
    $tracking_no = "TRK" . rand(10000, 99999);
    $payment_id = "COD" . rand(1000, 9999);
    $invoice_no = "INV-" . date("YmdHis");

    // ✅ Calculate total
    $total_price = 0;
    $cart_query = "SELECT c.*, p.product_title, p.product_price, p.product_image1 
                   FROM cart_details c 
                   JOIN products p ON c.product_id = p.product_id 
                   WHERE c.user_id='$user_id'";
    $cart_result = mysqli_query($conn, $cart_query);
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $price = (float) str_replace("Rs.", "", $row['product_price']);
        $qty = $row['quantity'];
        $total_price += ($price * $qty);
    }

    // ✅ Insert into orders
    $insert_order = "INSERT INTO orders 
        (user_id,name,email,phone,address,pincode,total_price,payment_mode,payment_id,tracking_no,invoice_no,status,created_at) 
        VALUES 
        ('$user_id','$name','$email','$phone','$address','$pincode','$total_price','COD','$payment_id','$tracking_no','$invoice_no','Pending',NOW())";

    if (mysqli_query($conn, $insert_order)) {
        $order_id = mysqli_insert_id($conn);

        // ✅ Insert items into order_items
        mysqli_data_seek($cart_result, 0);
        while ($row = mysqli_fetch_assoc($cart_result)) {
            $product_id = $row['product_id'];
            $product_name = $row['product_title'];
            $product_image = $row['product_image1'];
            $price = (float) str_replace("Rs.", "", $row['product_price']);
            $qty = $row['quantity'];

            $insert_item = "INSERT INTO order_items 
                (order_id, invoice_no, product_id, product_name, product_image, price, quantity) 
                VALUES 
                ('$order_id','$invoice_no','$product_id','$product_name','$product_image','$price','$qty')";
            mysqli_query($conn, $insert_item);
        }

        // ✅ Clear cart
        mysqli_query($conn, "DELETE FROM cart_details WHERE user_id='$user_id'");

        // ✅ Generate Invoice HTML from template
        ob_start();
        $_GET['invoice'] = $invoice_no;
        include('invoice_template.php');
        $invoice_html = ob_get_clean();

        // ✅ Create PDF from HTML
        $dompdf = new Dompdf();
        $dompdf->loadHtml($invoice_html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdfOutput = $dompdf->output();

        // ✅ Send Invoice Email with PDF Attachment
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'psthomedecor@gmail.com'; // 🔹 your Gmail
            $mail->Password = 'jfwzcltywssaoiqt';    // Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('psthomedecor@gmail.com', 'PST Home Decor');
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = "Invoice - $invoice_no";
            $mail->Body = "Dear $name,<br><br>Thank you for your order.<br>
                              Please find your invoice attached as PDF.<br><br>Regards,<br>PST Home Decor";

            // Attach PDF
            $mail->addStringAttachment($pdfOutput, "Invoice-$invoice_no.pdf");

            $mail->send();
        } catch (Exception $e) {
            error_log("Mail Error: {$mail->ErrorInfo}");
        }

        // ✅ Redirect to invoice page
        header("Location: invoice.php?invoice=$invoice_no");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>