<?php
include 'db.php';

// 1. Pehle product ka purana data nikalna
if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
    $p = mysqli_fetch_assoc($res);
}

// 2. Jab user "Update" button dabaye
if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $p_price = $_POST['p_price'];
    $s_price = $_POST['s_price'];
    $qty = $_POST['qty'];
    $min_stock = $_POST['min_stock'];

    $sql = "UPDATE products SET 
            product_name='$name', 
            category='$category', 
            purchase_price='$p_price', 
            sale_price='$s_price', 
            stock_qty='$qty', 
            min_stock='$min_stock' 
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: inventory.php?msg=Updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        /* Sidebar fix aur layout design */
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; } 
        .card { border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); background: white; }
        .form-label { font-weight: 600; color: #333; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h3 class="fw-bold mb-4">✏️ Edit Product: <span class="text-primary"><?php echo $p['product_name']; ?></span></h3>
        
        <div class="card p-4">
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="p_name" class="form-control" value="<?php echo $p['product_name']; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" value="<?php echo $p['category']; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Purchase Price</label>
                        <input type="number" step="0.01" name="p_price" class="form-control" value="<?php echo $p['purchase_price']; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sale Price</label>
                        <input type="number" step="0.01" name="s_price" class="form-control" value="<?php echo $p['sale_price']; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Current Stock</label>
                        <input type="number" name="qty" class="form-control" value="<?php echo $p['stock_qty']; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Min Stock Alert</label>
                        <input type="number" name="min_stock" class="form-control" value="<?php echo $p['min_stock']; ?>">
                    </div>
                    <div class="col-12 mt-4 text-center">
                        <hr>
                        <button type="submit" name="update_product" class="btn btn-primary px-5 py-2 fw-bold">Update Product Info</button>
                        <a href="inventory.php" class="btn btn-light px-5 py-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>