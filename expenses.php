<?php
include 'db.php';

// Kharcha save karne ka logic
if (isset($_POST['add_expense'])) {
    $name = mysqli_real_escape_string($conn, $_POST['expense_name']);
    $amount = $_POST['amount'];
    mysqli_query($conn, "INSERT INTO expenses (expense_name, amount) VALUES ('$name', '$amount')");
    header("Location: expenses.php?msg=Added");
}

// Kharcha delete karne ka logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM expenses WHERE id='$id'");
    header("Location: expenses.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daily Expenses | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h3 class="fw-bold mb-4">💸 Daily Expenses</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Add New Expense</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Expense Description</label>
                        <input type="text" name="expense_name" class="form-control" placeholder="e.g. Electricity Bill, Chai, Lunch" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Amount (Rs)</label>
                        <input type="number" name="amount" class="form-control" placeholder="0.00" required>
                    </div>
                    <button type="submit" name="add_expense" class="btn btn-primary w-100 fw-bold">Save Expense</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Today's Expenses</h5>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $today = date('Y-m-d');
                        $res = mysqli_query($conn, "SELECT * FROM expenses WHERE DATE(expense_date) = '$today' ORDER BY id DESC");
                        $total_exp = 0;
                        while($row = mysqli_fetch_assoc($res)){
                            $total_exp += $row['amount'];
                            echo "<tr>
                                    <td>{$row['expense_name']}</td>
                                    <td class='fw-bold text-danger'>Rs ".number_format($row['amount'])."</td>
                                    <td>".date('h:i A', strtotime($row['expense_date']))."</td>
                                    <td><a href='expenses.php?delete={$row['id']}' class='text-danger'><i class='fa fa-trash'></i></a></td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-dark">
                            <th>Total Expense Today</th>
                            <th colspan="3">Rs <?php echo number_format($total_exp); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>