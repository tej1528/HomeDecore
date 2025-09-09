<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f8f8;
            color: #333;
        }

        .invoice-box {
            width: 900px;
            margin: 30px auto;
            background: #fff;
            border: 2px solid #f9c52d;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 30px 40px;
            border-radius: 10px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 4px solid #f9c52d;
        }

        header .logo img {
            height: 70px;
            /* adjust size if needed */
            width: auto;
        }

        header .contact {
            text-align: right;
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }

        .invoice-title {
            background: #f9c52d;
            color: #000;
            display: inline-block;
            padding: 10px 20px;
            font-weight: bold;
            margin-top: 25px;
            font-size: 20px;
            border-radius: 5px;
        }

        .invoice-details {
            margin-top: 25px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
        }

        .invoice-details h2 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 2px;
            color: #222;
        }

        .invoice-details p {
            margin: 5px 0;
            color: #555;
        }

        .bill-info {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: #444;
            background: #fafafa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 14px;
            border-radius: 8px;
            overflow: hidden;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            text-align: center;
            padding: 12px;
        }

        table th {
            background: #f9c52d;
            color: #111;
            text-transform: uppercase;
            font-size: 13px;
        }

        table tr:nth-child(even) {
            background: #fdfdfd;
        }

        table tr:hover {
            background: #fff9e5;
            transition: 0.3s ease-in-out;
        }

        .totals {
            margin-top: 20px;
            text-align: right;
            font-size: 14px;
        }

        .totals p {
            margin: 5px 0;
        }

        .totals h3 {
            background: #222;
            color: #fff;
            padding: 12px 20px;
            display: inline-block;
            border-radius: 5px;
        }

        .payment {
            margin-top: 30px;
            font-size: 14px;
            background: #fef9e7;
            border: 1px solid #f9c52d;
            padding: 15px;
            border-radius: 8px;
        }

        .signature {
            margin-top: 50px;
            text-align: right;
            font-size: 14px;
            color: #333;
        }

        .signature p {
            margin: 3px 0;
        }

        .terms {
            margin-top: 30px;
            font-size: 12px;
            color: #555;
            line-height: 1.6;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            border-top: 3px solid #f9c52d;
            padding-top: 12px;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="invoice-box">

        <header>
            <div class="logo">
                <!-- Your website logo -->
                <img src="../img/logo/pstlog5.php" alt="Company Logo">

            </div>
            <div class="contact">
                +123 456 789 | +123 456 789<br>
                New York Street, NY 12A<br>
                yourname@gmail.com | www.youtube.com
            </div>
        </header>

        <div class="invoice-title">INVOICE</div>

        <div class="invoice-details">
            <h2>INVOICE DETAILS</h2>
            <p>Invoice No: 097999 | Invoice ID: AA00099 | Date: 2025-09-03</p>
        </div>

        <div class="bill-info">
            <div>
                <b>INVOICE TO</b><br>
                Leonardo Doe<br>
                2022 March 4<br>
                Calculator, TN 3004
            </div>
            <div>
                <b>Invoice Info</b><br>
                Sub: Work Design<br>
                Ref: Design Services<br>
                Date: December 2025
            </div>
        </div>

        <table>
            <tr>
                <th>Item Description</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
            <tr>
                <td>Flyer Design</td>
                <td>$300.00</td>
                <td>03</td>
                <td>$900.00</td>
            </tr>
            <tr>
                <td>Business Card Design</td>
                <td>$200.00</td>
                <td>03</td>
                <td>$600.00</td>
            </tr>
            <tr>
                <td>Invoice Design</td>
                <td>$250.00</td>
                <td>02</td>
                <td>$500.00</td>
            </tr>
            <tr>
                <td>Logo Design</td>
                <td>$300.00</td>
                <td>02</td>
                <td>$600.00</td>
            </tr>
            <tr>
                <td>Web Design</td>
                <td>$500.00</td>
                <td>01</td>
                <td>$500.00</td>
            </tr>
        </table>

        <div class="totals">
            <p>Sub Total: $3100.00</p>
            <p>Tax VAT 11%: $465.00</p>
            <p>Discount 20%: $155.45</p>
            <h3>TOTAL DUE: $3410.00</h3>
        </div>

        <div class="payment">
            <b>Payment Method We Accept</b><br>
            Card Payment<br>
            We Accept Method We Accept
        </div>

        <div class="signature">
            <p>______________________</p>
            <p><b>Daniel THOMSON</b></p>
            <p>President</p>
        </div>

        <div class="terms">
            <b>Terms & Conditions</b><br>
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
            dolore magna aliqua.
        </div>

        <footer>
            Thank You For Your Business
        </footer>
    </div>
</body>

</html>