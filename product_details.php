<?php 
include 'db.php'; 

// URL se image aur price lena aur check karna ke data aa raha hai
$item_img = isset($_GET['item']) ? $_GET['item'] : 'default.jpg'; 
$item_price = isset($_GET['price']) ? $_GET['price'] : '0';

// Item ka naam saaf karna
$item_name = ucwords(str_replace(['1','2','3','4','5','6','7','8','9','0','_','.jpg','.png','-'], ' ', $item_img));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy <?php echo $item_name; ?> | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #fdfdfd; font-family: -apple-system, sans-serif; }
        .main-content { margin-left: 250px; padding: 50px; }
        .product-img { width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: 0.3s; }
        .product-img:hover { transform: scale(1.02); }
        .buy-card { background: white; padding: 35px; border-radius: 20px; border: 1px solid #eee; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .btn-buy { 
            background: #e60023; 
            color: white; 
            border-radius: 30px; 
            padding: 15px; 
            font-weight: bold; 
            width: 100%; 
            border: none; 
            display: inline-block;
            text-align: center;
            text-decoration: none;
            font-size: 18px;
            transition: 0.3s;
        }
        .btn-buy:hover { background: #ad001a; color: white; transform: translateY(-2px); }
        .price-text { color: #e60023; font-size: 28px; font-weight: bold; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <img src="img/<?php echo $item_img; ?>" class="product-img" alt="<?php echo $item_name; ?>">
            </div>

            <div class="col-md-6">
                <div class="buy-card">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="shop.php" class="text-decoration-none text-muted">Shop</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $item_name; ?></li>
                        </ol>
                    </nav>
                    
                    <h1 class="fw-bold mb-2"><?php echo $item_name; ?></h1>
                    <p class="text-muted mb-4">Premium Quality Product - Limited Edition Fashion Collection</p>
                    
                    <div class="my-4">
                        <div class="price-text">Rs. <?php echo number_format($item_price); ?></div>
                        <p class="text-success fw-bold"><i class="fas fa-truck-fast"></i> In Stock - Fast Shipping</p>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold mb-2">Select Quantity:</label>
                        <select class="form-select rounded-pill w-50" id="quantity">
                            <option value="1">1 Piece</option>
                            <option value="2">2 Pieces</option>
                            <option value="3">3 Pieces</option>
                        </select>
                    </div>

                    <a href="checkout.php?item=<?php echo urlencode($item_img); ?>&price=<?php echo $item_price; ?>" class="btn btn-buy shadow">
                        <i class="fas fa-shopping-bag me-2"></i> Order Now
                    </a>

                    <div class="mt-4 border-top pt-4">
                        <div class="row text-center">
                            <div class="col-6">
                                <p class="small text-muted mb-0"><i class="fas fa-shield-alt text-primary d-block mb-1"></i> Secure Checkout</p>
                            </div>
                            <div class="col-6">
                                <p class="small text-muted mb-0"><i class="fas fa-undo text-primary d-block mb-1"></i> 7 Days Return</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>