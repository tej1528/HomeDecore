<?php
include('../admin/conection.php');
require '../dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$invoice_no = $_GET['invoice'] ?? '';
if (!$invoice_no) {
    die("Invalid Invoice Request!");
}

$order_query = "SELECT * FROM orders WHERE invoice_no='$invoice_no' LIMIT 1";
$res = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($res);
if (!$order) {
    die("Invoice not found!");
}

$items_query = "SELECT * FROM order_items WHERE invoice_no='$invoice_no'";
$items_result = mysqli_query($conn, $items_query);

$html = '<h2 style="text-align:center;color:#27ae60;">Invoice #' . $order['invoice_no'] . '</h2>
<p><strong>Name:</strong> ' . $order['name'] . '<br>
<strong>Email:</strong> ' . $order['email'] . '<br>
<strong>Phone:</strong> ' . $order['phone'] . '<br>
<strong>Address:</strong> ' . $order['address'] . ' - ' . $order['pincode'] . '</p>
<hr>
<table width="100%" border="1" cellspacing="0" cellpadding="5">
<tr>
    <th>Product</th><th>Qty</th><th>Price</th><th>Total</th>
</tr>';

$subtotal = 0;
while ($item = mysqli_fetch_assoc($items_result)) {
    $line_total = $item['price'] * $item['quantity'];
    $subtotal += $line_total;
    $html .= '<tr>
                <td>' . $item['product_name'] . '</td>
                <td>' . $item['quantity'] . '</td>
                <td>Rs.' . number_format($item['price'], 2) . '</td>
                <td>Rs.' . number_format($line_total, 2) . '</td>
              </tr>';
}

$total = $subtotal + ($subtotal * 0.10) - ($subtotal * 0.05);
$html .= '<tr><td colspan="3" align="right"><strong>Total Due</strong></td>
<td><strong>Rs.' . number_format($total, 2) . '</strong></td></tr>';
$html .= '</table>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("invoice_$invoice_no.pdf", ["Attachment" => true]);
