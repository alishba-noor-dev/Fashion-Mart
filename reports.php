<?php
include 'db.php';

// Agar month aur year select nahi kiya to current month dikhayega
$selected_month = $_GET['month'] ?? date('m');
$selected_year = $_GET['year'] ?? date('Y');

// 1. Poore mahine ki Total Sale
$month_sales_query = mysqli_query($conn, "SELECT SUM(payable) as total FROM sales WHERE MONTH(sale_date) = '$selected_month' AND YEAR(sale_date) = '$selected_year'");
$month_sales = mysqli_fetch_assoc($month_sales_query)['total'] ?? 0;

// 2. Poore mahine ka Gross Profit
$month_profit_query = mysqli_query($conn, "
    SELECT SUM((si.price - p.purchase_price) * si.qty) as total_profit 
    FROM sale_items si 
    JOIN sales s ON si.sale_id = s.id 
    JOIN products p ON si.product_name = p.product_name 
    WHERE MONTH(s.sale_date) = '$selected_month' AND YEAR(s.sale_date) = '$selected_year'
");
$month_profit = mysqli_fetch_assoc($month_profit_query)['total_profit'] ?? 0;

// 3. Poore mahine ke Total Expenses
$month_exp_query = mysqli_query($conn, "SELECT SUM(amount) as total_exp FROM expenses WHERE MONTH(expense_date) = '$selected_month' AND YEAR(expense_date) = '$selected_year'");
$month_exp = mysqli_fetch_assoc($month_exp_query)['total_exp'] ?? 0;

// 4. Net Income (Profit - Expenses)
$net_income = $month_profit - $month_exp;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monthly Report | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .report-card { border: none; border-radius: 15px; padding: 20px; color: white; margin-bottom: 20px; }
        .bg-sales { background: #11998e; }
        .bg-profit { background: #2c3e50; }
        .bg-expense { background: #cb2d3e; }
        .bg-net { background: #2193b0; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h3 class="fw-bold mb-4">📊 Monthly Business Report</h3>

    <div class="card p-4 mb-4 border-0 shadow-sm">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Select Month</label>
                <select name="month" class="form-select">
                    <?php
                    for ($m=1; $m<=12; $m++) {
                        $monthName = date('F', mktime(0, 0, 0, $m, 1));
                        $selected = ($m == $selected_month) ? 'selected' : '';
                        echo "<option value='$m' $selected>$monthName</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Select Year</label>
                <select name="year" class="form-select">
                    <option value="2024" <?php if($selected_year == '2024') echo 'selected'; ?>>2024</option>
                    <option value="2025" <?php if($selected_year == '2025') echo 'selected'; ?>>2025</option>
                    <option value="2026" <?php if($selected_year == '2026') echo 'selected'; ?>>2026</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fa fa-filter me-2"></i> Generate Report</button>
            </div>
        </form>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="report-card bg-sales">
                <h6>Total Sales</h6>
                <h3 class="fw-bold">Rs <?php echo number_format($month_sales); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="report-card bg-profit">
                <h6>Gross Profit</h6>
                <h3 class="fw-bold">Rs <?php echo number_format($month_profit); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="report-card bg-expense">
                <h6>Total Expenses</h6>
                <h3 class="fw-bold">Rs <?php echo number_format($month_exp); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="report-card bg-net">
                <h6>Net Net Income</h6>
                <h3 class="fw-bold">Rs <?php echo number_format($net_income); ?></h3>
            </div>
        </div>
    </div>

    <div class="card p-4 border-0 shadow-sm mt-3">
        <h5 class="fw-bold mb-3">Expense Breakdown (This Month)</h5>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $exp_list = mysqli_query($conn, "SELECT * FROM expenses WHERE MONTH(expense_date) = '$selected_month' AND YEAR(expense_date) = '$selected_year' ORDER BY expense_date DESC");
                if(mysqli_num_rows($exp_list) > 0) {
                    while($e = mysqli_fetch_assoc($exp_list)) {
                        echo "<tr>
                                <td>".date('d M, Y', strtotime($e['expense_date']))."</td>
                                <td>{$e['expense_name']}</td>
                                <td class='text-danger fw-bold'>Rs ".number_format($e['amount'])."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center'>No expenses found for this month.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>