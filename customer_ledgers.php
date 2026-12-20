<?php
include 'db.php';

// Agar koi payment update karni ho
if(isset($_POST['update_payment'])){
    $id = $_POST['ledger_id'];
    $new_paid = $_POST['new_paid'];
    
    $get_data = mysqli_query($conn, "SELECT total_amount, paid_amount FROM customer_ledgers WHERE id = '$id'");
    $row = mysqli_fetch_assoc($get_data);
    
    $total_paid = $row['paid_amount'] + $new_paid;
    $new_due = $row['total_amount'] - $total_paid;
    $status = ($new_due <= 0) ? 'Paid' : 'Partial';

    mysqli_query($conn, "UPDATE customer_ledgers SET paid_amount = '$total_paid', due_amount = '$new_due', status = '$status' WHERE id = '$id'");
    header("Location: customer_ledgers.php?msg=Updated");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Ledgers | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .ledger-card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: none; padding: 20px; }
        .badge-pending { background: #ff4757; }
        .badge-partial { background: #ffa502; }
        .badge-paid { background: #2ed573; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fa fa-address-book text-primary me-2"></i> Customer Ledgers (Udhaar Hisab)</h3>
        <a href="profit_loss.php" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left me-1"></i> Back to Profit/Loss</a>
    </div>

    <div class="ledger-card">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Total Bill</th>
                    <th>Paid</th>
                    <th>Remaining Due</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM customer_ledgers ORDER BY due_amount DESC");
                while($row = mysqli_fetch_assoc($query)){
                    $status_class = "badge-" . strtolower($row['status']);
                    echo "<tr>
                            <td><span class='fw-bold'>{$row['customer_name']}</span></td>
                            <td>{$row['customer_phone']}</td>
                            <td>Rs ".number_format($row['total_amount'])."</td>
                            <td class='text-success'>Rs ".number_format($row['paid_amount'])."</td>
                            <td class='text-danger fw-bold'>Rs ".number_format($row['due_amount'])."</td>
                            <td><span class='badge {$status_class}'>{$row['status']}</span></td>
                            <td>
                                <button class='btn btn-sm btn-outline-primary' data-bs-toggle='modal' data-bs-target='#payModal{$row['id']}'>
                                    <i class='fa fa-hand-holding-dollar'></i> Pay
                                </button>
                            </td>
                          </tr>";

                    // Payment Modal
                    echo "
                    <div class='modal fade' id='payModal{$row['id']}'>
                        <div class='modal-dialog modal-sm'>
                            <form method='POST' class='modal-content'>
                                <div class='modal-header'><h6>Update Payment</h6></div>
                                <div class='modal-body'>
                                    <input type='hidden' name='ledger_id' value='{$row['id']}'>
                                    <label class='small fw-bold'>Amount Paying Now:</label>
                                    <input type='number' name='new_paid' class='form-control mb-2' required>
                                    <small class='text-muted'>Remaining: Rs {$row['due_amount']}</small>
                                </div>
                                <div class='modal-footer'>
                                    <button type='submit' name='update_payment' class='btn btn-success btn-sm w-100'>Confirm Payment</button>
                                </div>
                            </form>
                        </div>
                    </div>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>