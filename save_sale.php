<?php
include 'db.php';

// POS se bheja gaya data pakarna (JSON format mein)
$data = json_decode(file_get_contents('php://input'), true);

if (!empty($data['cart'])) {
    $invoice = "INV-" . rand(10000, 99999);
    $total = $data['total'];
    $discount = isset($data['discount']) ? $data['discount'] : 0;
    
    $customer_name = mysqli_real_escape_string($conn, $data['customer_name']);
    $customer_phone = mysqli_real_escape_string($conn, $data['customer_phone']);
    
    // NAYA: POS se bheja gaya udhaar ka signal
    $is_credit = isset($data['is_credit']) ? $data['is_credit'] : false;

    // 1. Sales table mein main record save karein
    $query = "INSERT INTO sales (invoice_no, total_amount, discount, payable, customer_name, customer_phone, sale_date) 
              VALUES ('$invoice', '$total', '$discount', '$total', '$customer_name', '$customer_phone', NOW())";
    
    if(mysqli_query($conn, $query)) {
        $sale_id = mysqli_insert_id($conn);

        // 2. Har item ko sale_items mein dalna aur stock kam karna
        foreach ($data['cart'] as $item) {
            $p_id = $item['id'];
            $qty = $item['qty'];
            $price = $item['price'];
            $name = mysqli_real_escape_string($conn, $item['name']);
            $subtotal = $price * $qty;

            // Item save karein (Make sure column name subtotal hi ho aapki table mein)
            mysqli_query($conn, "INSERT INTO sale_items (sale_id, product_name, qty, price, subtotal) 
                                 VALUES ('$sale_id', '$name', '$qty', '$price', '$subtotal')");

            // STOCK KAM KAREIN
            mysqli_query($conn, "UPDATE products SET stock_qty = stock_qty - $qty WHERE id = '$p_id'");
        }

        // 3. LEDGER LOGIC: Sirf tabhi ledger mein jaye jab "Udhaar" wala checkbox tick ho
        if ($is_credit == true && !empty($customer_name) && strtolower($customer_name) != "guest") {
            
            // Check karein ke kya is phone number se pehle koi record hai?
            $check_ledger = mysqli_query($conn, "SELECT id, total_amount, due_amount FROM customer_ledgers WHERE customer_phone = '$customer_phone'");
            
            if (mysqli_num_rows($check_ledger) > 0) {
                // Purana customer hai, uska record update karein
                $ledger_row = mysqli_fetch_assoc($check_ledger);
                $new_total = $ledger_row['total_amount'] + $total;
                $new_due = $ledger_row['due_amount'] + $total;
                
                mysqli_query($conn, "UPDATE customer_ledgers SET total_amount = '$new_total', due_amount = '$new_due', status = 'Pending' WHERE id = '{$ledger_row['id']}'");
            } else {
                // Bilkul naya customer hai, entry insert karein
                mysqli_query($conn, "INSERT INTO customer_ledgers (customer_name, customer_phone, total_amount, paid_amount, due_amount, status) 
                                     VALUES ('$customer_name', '$customer_phone', '$total', 0, '$total', 'Pending')");
            }
        }

        echo json_encode(['status' => 'success', 'invoice' => $invoice]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
}
?>