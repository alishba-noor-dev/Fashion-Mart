<?php
include 'db.php';

$id = $_GET['id'];
$sale_query = mysqli_query($conn, "SELECT * FROM sales WHERE id = '$id'");
$sale = mysqli_fetch_assoc($sale_query);

$items_query = mysqli_query($conn, "SELECT * FROM sale_items WHERE sale_id = '$id'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $sale['invoice_no']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; line-height: 1.2; width: 80mm; margin: 0 auto; padding: 10px; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .header { margin-bottom: 15px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 20px; text-transform: uppercase; }
        .info { margin-bottom: 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { border-bottom: 1px dashed #000; border-top: 1px dashed #000; text-align: left; padding: 5px 0; font-size: 12px; }
        td { padding: 5px 0; vertical-align: top; font-size: 12px; }
        .totals { border-top: 1px dashed #000; margin-top: 10px; padding-top: 5px; }
        .footer { margin-top: 20px; font-size: 11px; border-top: 1px dashed #000; padding-top: 10px; }
        
        @media print {
            .no-print { display: none; }
            body { width: 80mm; margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px; cursor: pointer;">Print Bill</button>
        <a href="pos.php" style="padding: 10px; text-decoration: none; background: #eee; color: #000; margin-left: 10px;">Back to POS</a>
    </div>

    <div class="header text-center">
        <h2>Fashion Mart</h2>
        <p>Main Bazaar, Rawalpindi<br>Phone: 0300-1234567</p>
    </div>

    <div class="info">
        <div class="d-flex justify-content-between">
            <span><strong>Invoice:</strong> #<?php echo $sale['invoice_no']; ?></span><br>
            <span><strong>Date:</strong> <?php echo date('d-M-Y h:i A', strtotime($sale['sale_date'])); ?></span><br>
            <span><strong>Customer:</strong> <?php echo $sale['customer_name'] ?? 'Guest'; ?></span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th class="text-right">Price</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = mysqli_fetch_assoc($items_query)): ?>
            <tr>
                <td><?php echo $item['product_name']; ?></td>
                <td><?php echo $item['qty']; ?></td>
                <td class="text-right"><?php echo number_format($item['price']); ?></td>
                <td class="text-right"><?php echo number_format($item['price'] * $item['qty']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="totals">
        <div class="text-right fw-bold">Grand Total: Rs <?php echo number_format($sale['payable']); ?></div>
    </div>

    <div class="footer text-center">
        <p>Thank you for shopping at Fashion Mart!<br>
        Exchange possible within 3 days with receipt.</p>
        <p>Software by Alishba Noor</p>
    </div>

</body>
</html>