<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard | All Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: -apple-system, sans-serif; }
        .main-content { margin-left: 250px; padding: 40px; }
        .order-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .table thead { background: #343a40; color: white; }
        .status-badge { background: #e8f5e9; color: #2e7d32; padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .price-text { font-weight: bold; color: #e60023; }
        .btn-status { border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="fas fa-shopping-cart text-danger me-2"></i> New Customer Orders</h2>
            <button onclick="window.print()" class="btn btn-dark btn-sm"><i class="fas fa-print me-1"></i> Print Orders</button>
        </div>

        <div class="order-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer Details</th>
                            <th>Product Ordered</th>
                            <th>Total Price</th>
                            <th>Order Date</th>
                            <th>Action & Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Database se orders uthana (Status check ke saath)
                        $sql = "SELECT * FROM orders ORDER BY id DESC";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                // Default status agar database mein empty ho
                                $status = isset($row['status']) ? $row['status'] : 'Pending';
                                
                                echo "
                                <tr>
                                    <td>#{$row['id']}</td>
                                    <td>
                                        <div class='fw-bold'>{$row['customer_name']}</div>
                                        <small class='text-muted'><i class='fas fa-phone fa-xs'></i> {$row['customer_phone']}</small><br>
                                        <small class='text-muted'><i class='fas fa-map-marker-alt fa-xs'></i> {$row['customer_address']}</small>
                                    </td>
                                    <td><span class='badge bg-info text-dark'>{$row['product_name']}</span></td>
                                    <td class='price-text'>Rs. ".number_format($row['price'])."</td>
                                    <td>".date('d M, Y', strtotime($row['order_date']))."</td>
                                    <td>";
                                        
                                        // Agar status Pending hai to button dikhayein
                                        if($status == 'Pending') {
                                            echo "<a href='update_status.php?id={$row['id']}&status=Delivered' class='btn btn-warning btn-sm btn-status mb-1'><i class='fas fa-truck'></i> Mark Delivered</a>";
                                        } else {
                                            echo "<span class='status-badge d-block mb-1 text-center'><i class='fas fa-check-circle'></i> Delivered</span>";
                                        }

                                        // Delete Button
                                        echo " <a href='update_status.php?delete_id={$row['id']}' class='btn btn-outline-danger btn-sm btn-status' onclick='return confirm(\"Kya aap ye order delete karna chahte hain?\")'><i class='fas fa-trash'></i></a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-4'>Abhi tak koi order nahi aaya.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>