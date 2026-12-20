<?php
include 'db.php';

// Default Dates (Aaj ki date)
$from_date = $_POST['from_date'] ?? date('Y-m-d');
$to_date = $_POST['to_date'] ?? date('Y-m-d');

// 1. Total Sales (Tax/Discount ke baad wali final amount)
$sales_query = mysqli_query($conn, "SELECT SUM(payable) as total_sales FROM sales WHERE DATE(sale_date) BETWEEN '$from_date' AND '$to_date'");
$sales_data = mysqli_fetch_assoc($sales_query);
$total_sales = $sales_data['total_sales'] ?? 0;

// 2. Cost of Goods Sold (Jo maal bika uski khareedari keemat - Profit nikalne ke liye)
$cost_query = mysqli_query($conn, "
    SELECT SUM(p.purchase_price * si.qty) as total_cost 
    FROM sale_items si 
    JOIN sales s ON si.sale_id = s.id 
    JOIN products p ON si.product_name = p.product_name 
    WHERE DATE(s.sale_date) BETWEEN '$from_date' AND '$to_date'
");
$cost_data = mysqli_fetch_assoc($cost_query);
$total_cost = $cost_data['total_cost'] ?? 0;

// 3. Gross Profit (Sale - Purchase Price)
$gross_profit = $total_sales - $total_cost;

// 4. Total Expenses (Jo aapne expenses.php mein add kiye honge)
$expense_query = mysqli_query($conn, "SELECT SUM(amount) as total_exp FROM expenses WHERE DATE(expense_date) BETWEEN '$from_date' AND '$to_date'");
$expense_data = mysqli_fetch_assoc($expense_query);
$total_expenses = $expense_data['total_exp'] ?? 0;

// 5. Net Profit (Asli Munafa = Gross Profit - Expenses)
$net_profit = $gross_profit - $total_expenses;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profit & Loss Report | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .report-card { border: none; border-radius: 15px; padding: 25px; color: white; margin-bottom: 20px; }
        .bg-sales { background: linear-gradient(45deg, #2193b0, #6dd5ed); }
        .bg-cost { background: linear-gradient(45deg, #606c88, #3f4c6b); }
        .bg-expense { background: linear-gradient(45deg, #ed213a, #93291e); }
        .bg-profit { background: linear-gradient(45deg, #11998e, #38ef7d); }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold m-0">📊 Profit & Loss Report</h3>
    <a href="customer_ledgers.php" class="btn btn-primary shadow-sm">
        <i class="fa fa-users me-2"></i> View Customer Ledgers
    </a>
</div>

    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
        <form method="POST" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">From Date</label>
                <input type="date" name="from_date" class="form-control" value="<?php echo $from_date; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">To Date</label>
                <input type="date" name="to_date" class="form-control" value="<?php echo $to_date; ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-dark w-100 p-2 mt-2"><i class="fa fa-filter me-2"></i> Generate Report</button>
            </div>
        </form>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="report-card bg-sales shadow-sm">
                <h6>Total Sales</h6>
                <h3 class="fw-bold">Rs <?php echo number_format($total_sales, 2); ?></h3>
                <small>Total amount received</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="report-card bg-cost shadow-sm">
                <h6>Cost of Goods</h6>
                <h3 class="fw-bold">Rs <?php echo number_format($total_cost, 2); ?></h3>
                <small>Buying price of sold items</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="report-card bg-expense shadow-sm">
                <h6>Total Expenses</h6>
                <h3 class="fw-bold">Rs <?php echo number_format($total_expenses, 2); ?></h3>
                <small>Shop bills, rent, etc.</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="report-card bg-profit shadow-sm">
                <h6>Net Profit</h6>
                <h2 class="fw-bold">Rs <?php echo number_format($net_profit, 2); ?></h2>
                <small>Your final earnings ✨</small>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4" style="border-radius: 15px;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Report Summary (<?php echo date('d M Y', strtotime($from_date)); ?> - <?php echo date('d M Y', strtotime($to_date)); ?>)</h5>
            <table class="table table-bordered align-middle">
                <tr class="table-light">
                    <td>Total Income (A)</td>
                    <td class="text-success fw-bold text-end">Rs <?php echo number_format($total_sales, 2); ?></td>
                </tr>
                <tr>
                    <td>Cost of Products (B)</td>
                    <td class="text-danger text-end">- Rs <?php echo number_format($total_cost, 2); ?></td>
                </tr>
                <tr>
                    <td>Operating Expenses (C)</td>
                    <td class="text-danger text-end">- Rs <?php echo number_format($total_expenses, 2); ?></td>
                </tr>
                <tr class="table-dark">
                    <td class="fw-bold text-white">Net Income (A - B - C)</td>
                    <td class="text-end fw-bold text-white" style="font-size: 1.2rem;">Rs <?php echo number_format($net_profit, 2); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

</body>
</html>