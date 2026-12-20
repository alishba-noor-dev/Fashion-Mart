<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventory | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .inventory-card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); background: white; }
        .table thead { background: #2c3e50; color: white; }
        .low-stock { background: #fff5f5 !important; color: #d9534f; font-weight: bold; }
        .prod-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><i class="fa fa-boxes-stacked me-2 text-primary"></i> Inventory Management</h3>
            <a href="add_product.php" class="btn btn-primary shadow-sm"><i class="fa fa-plus me-1"></i> Add New Product</a>
        </div>

        <div class="mb-3">
            <div class="input-group shadow-sm" style="max-width: 400px;">
                <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Search product or category...">
            </div>
        </div>

        <div class="inventory-card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="inventoryTable">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Cost</th>
                            <th>Retail (Sale)</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($query)){
                            $is_low = ($row['stock_qty'] <= $row['min_stock']);
                            $row_class = $is_low ? 'low-stock' : '';
                            // Image path check
                            $img_path = !empty($row['image']) ? "img/".$row['image'] : "img/default.jpg";
                        ?>
                        <tr class="<?php echo $row_class; ?>">
                            <td><img src="<?php echo $img_path; ?>" class="prod-img" alt="img"></td>
                            
                            <td>
                                <strong><?php echo $row['product_name']; ?></strong><br>
                                <small class="text-muted">#<?php echo $row['barcode'] ?: 'No Barcode'; ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?php echo $row['category']; ?></span></td>
                            
                            <td class="text-muted">Rs <?php echo number_format($row['purchase_price']); ?></td>
                            
                            <td class="fw-bold text-success">Rs <?php echo number_format($row['sale_price']); ?></td>
                            
                            <td><?php echo $row['stock_qty']; ?></td>
                            
                            <td>
                                <?php if($is_low): ?>
                                    <span class="badge bg-danger"><i class="fa fa-warning"></i> Low Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i></a>
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="fa fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Real-time Search Logic
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#inventoryTable tbody tr');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>