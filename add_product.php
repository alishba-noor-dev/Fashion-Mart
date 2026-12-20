<?php
include 'db.php';
$message = "";

if (isset($_POST['save_product'])) {
    $barcode = mysqli_real_escape_string($conn, $_POST['barcode']);
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $p_price = $_POST['p_price'];
    $s_price = $_POST['s_price'];
    $qty = $_POST['qty'];
    $min_stock = $_POST['min_stock'];

    // --- NAYA CODE: Image Handling ---
    $image = $_FILES['p_image']['name'];
    $target = "img/" . basename($image);

    $sql = "INSERT INTO products (barcode, product_name, category, purchase_price, sale_price, stock_qty, min_stock, image) 
            VALUES ('$barcode', '$name', '$category', '$p_price', '$s_price', '$qty', '$min_stock', '$image')";

    if (mysqli_query($conn, $sql)) {
        if (move_uploaded_file($_FILES['p_image']['tmp_name'], $target)) {
            $message = "<div class='alert alert-success shadow-sm'>✨ Product & Image Added Successfully!</div>";
        } else {
            $message = "<div class='alert alert-warning'>✨ Product saved, but Image upload failed!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .btn-save { background: #2c3e50; color: white; border-radius: 10px; padding: 12px 30px; font-weight: bold; }
        .btn-save:hover { background: #1a252f; color: white; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark">📦 Add New Inventory Item</h3>
            <a href="inventory.php" class="btn btn-outline-secondary btn-sm">View Stock</a>
        </div>

        <?php echo $message; ?>

        <div class="card p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Barcode</label>
                        <input type="text" name="barcode" class="form-control" placeholder="Barcode">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Product Name</label>
                        <input type="text" name="p_name" class="form-control" placeholder="e.g. Men's Cotton Shirt" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold text-danger">Product Image (Very Important for Shop)</label>
                        <input type="file" name="p_image" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php
                            // DATABASE SE CATEGORIES LOAD KARNA
                            $cat_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
                            while($cat = mysqli_fetch_assoc($cat_query)) {
                                echo "<option value='{$cat['category_name']}'>{$cat['category_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Stock Quantity</label>
                        <input type="number" name="qty" class="form-control" placeholder="Quantity" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Purchase Price</label>
                        <input type="number" step="0.01" name="p_price" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Sale Price</label>
                        <input type="number" step="0.01" name="s_price" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Min Stock Alert</label>
                        <input type="number" name="min_stock" class="form-control" value="5">
                    </div>
                    <div class="col-12 text-center mt-4">
                        <button type="submit" name="save_product" class="btn btn-save shadow w-100">
                            <i class="fa fa-save me-2"></i> Save Product to Inventory
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>