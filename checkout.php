<?php 
include 'db.php'; 
// URL se data lena
$item_img = @$_GET['item']; 
$item_price = @$_GET['price'];
$item_name = ucwords(str_replace(['1','2','3','_','.jpg','.png'], ' ', $item_img));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Checkout | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .checkout-container { margin-left: 250px; padding: 40px; }
        .order-summary { background: white; padding: 25px; border-radius: 15px; border: 1px solid #ddd; }
        .form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn-confirm { background: #198754; color: white; border-radius: 30px; padding: 12px; width: 100%; font-weight: bold; border: none; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="checkout-container">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <div class="form-card">
                    <h4 class="mb-4"><i class="fas fa-truck me-2 text-success"></i> Shipping Details</h4>
                    <form action="place_order.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Phone Number</label>
                                <input type="number" name="phone" class="form-control" placeholder="03xxxxxxxxx" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Complete Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="House #, Street, City" required></textarea>
                        </div>
                        
                        <input type="hidden" name="product_name" value="<?php echo $item_name; ?>">
                        <input type="hidden" name="total_price" value="<?php echo $item_price; ?>">

                        <button type="submit" class="btn btn-confirm mt-3">Confirm Cash on Delivery</button>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="order-summary">
                    <h5>Order Summary</h5>
                    <hr>
                    <div class="d-flex align-items-center mb-3">
                        <img src="img/<?php echo $item_img; ?>" width="80" class="rounded me-3">
                        <div>
                            <h6 class="mb-0"><?php echo $item_name; ?></h6>
                            <small class="text-muted">Qty: 1</small>
                        </div>
                    </div>
                    <div class="d-between d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span>Rs. <?php echo number_format($item_price); ?></span>
                    </div>
                    <div class="d-between d-flex justify-content-between">
                        <span>Delivery Charges:</span>
                        <span class="text-success">FREE</span>
                    </div>
                    <hr>
                    <div class="d-between d-flex justify-content-between fw-bold fs-5">
                        <span>Total:</span>
                        <span class="text-danger">Rs. <?php echo number_format($item_price); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>