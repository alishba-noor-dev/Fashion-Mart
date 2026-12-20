<?php
include 'db.php';

// --- BILL DELETE KARNE KA LOGIC ---
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // 1. Pehle us bill ke items nikalo taake stock wapas kar sakein
    $items_query = mysqli_query($conn, "SELECT * FROM sale_items WHERE sale_id = '$delete_id'");
    while($item = mysqli_fetch_assoc($items_query)) {
        $p_name = $item['product_name'];
        $qty = $item['qty'];
        // Stock wapas barhao
        mysqli_query($conn, "UPDATE products SET stock_qty = stock_qty + $qty WHERE product_name = '$p_name'");
    }
    
    // 2. Ab bill aur uske items ko delete karo
    mysqli_query($conn, "DELETE FROM sale_items WHERE sale_id = '$delete_id'");
    mysqli_query($conn, "DELETE FROM sales WHERE id = '$delete_id'");
    
    header("Location: sales_history.php?msg=Deleted");
}

// --- SEARCH / FILTER LOGIC ---
$where = "WHERE 1=1";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND (invoice_no LIKE '%$s%' OR customer_name LIKE '%$s%')";
}
if (isset($_GET['date']) && !empty($_GET['date'])) {
    $d = mysqli_real_escape_string($conn, $_GET['date']);
    $where .= " AND DATE(sale_date) = '$d'";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales History | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .table-card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: none; padding: 20px; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h3 class="fw-bold mb-4">📜 Sales History</h3>

    <div class="card table-card mb-4">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search Invoice or Customer..." value="<?php echo $_GET['search'] ?? ''; ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="<?php echo $_GET['date'] ?? ''; ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="sales_history.php" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-card">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Date & Time</th>
                    <th>Discount</th> <th>Total Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($conn, "SELECT * FROM sales $where ORDER BY id DESC");
                if(mysqli_num_rows($q) > 0) {
                    while($row = mysqli_fetch_assoc($q)) {
                        // Discount agar 0 se zyada ho to hi dikhaye warna 0
                        $disc = isset($row['discount']) ? $row['discount'] : 0;
                        
                        echo "<tr>
                                <td class='fw-bold text-primary'>{$row['invoice_no']}</td>
                                <td>".($row['customer_name'] ?: 'Guest')."</td>
                                <td>".date('d M, Y h:i A', strtotime($row['sale_date']))."</td>
                                <td class='text-danger'>Rs ".number_format($disc)."</td> <td class='fw-bold text-success'>Rs ".number_format($row['payable'])."</td>
                                <td>
                                    <a href='print_bill.php?id={$row['id']}' class='btn btn-sm btn-info text-white' title='View/Print'><i class='fa fa-eye'></i></a>
                                    <a href='sales_history.php?delete_id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Kya aap waqai ye bill delete karna chahte hain? Stock wapas add ho jayega.\")' title='Delete'><i class='fa fa-trash'></i></a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No sales found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>