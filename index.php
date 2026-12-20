<?php
include 'db.php';

$today = date('Y-m-d');

// 1. Aaj ki total sale
$today_sales_query = mysqli_query($conn, "SELECT SUM(payable) as total FROM sales WHERE DATE(sale_date) = '$today'");
$today_sales_data = mysqli_fetch_assoc($today_sales_query);
$today_sales = $today_sales_data['total'] ?? 0;

// 2. Aaj ka Gross Profit (Sale - Purchase)
$profit_query = mysqli_query($conn, "
    SELECT SUM((si.price - p.purchase_price) * si.qty) as total_profit 
    FROM sale_items si 
    JOIN sales s ON si.sale_id = s.id 
    JOIN products p ON si.product_name = p.product_name 
    WHERE DATE(s.sale_date) = '$today'
");
$profit_data = mysqli_fetch_assoc($profit_query);
$today_profit = $profit_data['total_profit'] ?? 0;

// 3. NAYA: Aaj ke Total Expenses
$expense_query = mysqli_query($conn, "SELECT SUM(amount) as total_exp FROM expenses WHERE DATE(expense_date) = '$today'");
$expense_data = mysqli_fetch_assoc($expense_query);
$today_expenses = $expense_data['total_exp'] ?? 0;

// 4. NAYA: Net Income (Asli Bachat)
$net_income = $today_profit - $today_expenses;

// 5. Baaki Counts
$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));

// --- UPDATE: Low Stock Logic ---
// Hum wo items gin rahe hain jin ka stock unki apni set ki hui limit (min_stock) se kam ya barabar hai
$low_stock_query = mysqli_query($conn, "SELECT COUNT(*) as low_count FROM products WHERE stock_qty <= min_stock");
$low_stock_count = mysqli_fetch_assoc($low_stock_query)['low_count'];

$today_bills = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM sales WHERE DATE(sale_date) = '$today'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .main-content { margin-left: 250px; padding: 25px; }
        .stat-card { 
            border: none; border-radius: 15px; padding: 20px; color: white; 
            transition: 0.3s; height: 100%; min-height: 110px; display: flex; align-items: center;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h2 { font-size: 1.4rem; margin: 0; }
        .stat-card h6 { font-size: 0.7rem; text-transform: uppercase; opacity: 0.8; margin-bottom: 5px; }
        .bg-gradient-green { background: linear-gradient(45deg, #11998e, #38ef7d); }
        .bg-gradient-dark { background: linear-gradient(45deg, #2c3e50, #000000); }
        .bg-gradient-red { background: linear-gradient(45deg, #cb2d3e, #ef473a); }
        .bg-gradient-blue { background: linear-gradient(45deg, #2193b0, #6dd5ed); }
        .bg-gradient-orange { background: linear-gradient(45deg, #f12711, #f5af19); }
        .table-card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: none; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h3 class="fw-bold mb-4">Welcome to Fashion Mart Admin 🚀</h3>

    <div class="row g-3">
        <div class="col-md-2" style="width: 20%;">
            <div class="stat-card bg-gradient-green">
                <div class="w-100">
                    <h6>Today's Sale</h6>
                    <h2 class="fw-bold">Rs <?php echo number_format($today_sales); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-2" style="width: 20%;">
            <div class="stat-card bg-gradient-dark">
                <div class="w-100">
                    <h6>Gross Profit</h6>
                    <h2 class="fw-bold">Rs <?php echo number_format($today_profit); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-2" style="width: 20%;">
            <div class="stat-card bg-gradient-red">
                <div class="w-100">
                    <h6>Expenses</h6>
                    <h2 class="fw-bold">Rs <?php echo number_format($today_expenses); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-2" style="width: 20%;">
            <div class="stat-card bg-gradient-blue">
                <div class="w-100">
                    <h6>Net Income</h6>
                    <h2 class="fw-bold">Rs <?php echo number_format($net_income); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-2" style="width: 20%;">
            <div class="stat-card bg-gradient-orange">
                <div class="w-100 text-center">
                    <h6>Stock Alerts</h6>
                    <h2 class="fw-bold"><?php echo $low_stock_count; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-8">
            <div class="card table-card p-4">
                <h5 class="fw-bold mb-3">Recent Sales</h5>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice</th>
                            <th>Time</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent = mysqli_query($conn, "SELECT * FROM sales ORDER BY id DESC LIMIT 5");
                        while($r = mysqli_fetch_assoc($recent)){
                            echo "<tr>
                                    <td>{$r['invoice_no']}</td>
                                    <td>".date('h:i A', strtotime($r['sale_date']))."</td>
                                    <td class='fw-bold text-success'>Rs ".number_format($r['payable'])."</td>
                                    <td><a href='print_bill.php?id={$r['id']}' class='btn btn-sm btn-light'><i class='fa fa-eye'></i></a></td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card table-card p-4">
                <h5 class="fw-bold mb-3 text-danger">Stock Critical List</h5>
                <ul class="list-group list-group-flush">
                    <?php
                    // --- UPDATE: Yahan bhi min_stock use kiya taake list sahi nazar aaye ---
                    $critical = mysqli_query($conn, "SELECT product_name, stock_qty, min_stock FROM products WHERE stock_qty <= min_stock ORDER BY stock_qty ASC LIMIT 8");
                    if(mysqli_num_rows($critical) > 0){
                        while($c = mysqli_fetch_assoc($critical)){
                            // Badge ka color: Agar 0 hai to dark red, warna light red
                            $badge_color = ($c['stock_qty'] <= 0) ? 'bg-dark' : 'bg-danger';
                            echo "<li class='list-group-item d-flex justify-content-between align-items-center p-2 border-0'>
                                    <div>
                                        <p class='mb-0 small fw-bold'>{$c['product_name']}</p>
                                        <small class='text-muted' style='font-size: 10px;'>Alert at: {$c['min_stock']}</small>
                                    </div>
                                    <span class='badge {$badge_color} rounded-pill'>{$c['stock_qty']} left</span>
                                  </li>";
                        }
                    } else {
                        echo "<p class='text-muted small text-center p-3'>✅ All stock levels are good!</p>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>