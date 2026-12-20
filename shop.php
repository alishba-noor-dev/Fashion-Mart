<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Fashion Mart | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #ffffff; font-family: -apple-system, sans-serif; }
        .main-content { margin-left: 250px; padding: 20px; }
        
        /* Category Chips Styling */
        .category-wrapper {
            display: flex; gap: 10px; overflow-x: auto; padding: 10px 0;
            white-space: nowrap; scrollbar-width: none;
        }
        .category-wrapper::-webkit-scrollbar { display: none; }

        .cat-chip {
            background: #efefef; padding: 8px 20px; border-radius: 20px;
            color: #333; text-decoration: none; font-weight: 600;
            font-size: 14px; transition: 0.3s; border: 1px solid transparent;
        }
        .cat-chip:hover, .cat-chip.active { background: #000; color: #fff; }

        /* Pinterest Masonry Grid */
        .pin-grid { column-count: 5; column-gap: 15px; margin-top: 20px; }
        @media (max-width: 1200px) { .pin-grid { column-count: 3; } }
        @media (max-width: 800px) { .pin-grid { column-count: 2; } }

        .pin-card {
            break-inside: avoid; margin-bottom: 25px; position: relative;
            border-radius: 16px; overflow: hidden; transition: 0.3s; cursor: pointer;
            border: 1px solid #f0f0f0;
        }
        .pin-card img { width: 100%; display: block; border-radius: 16px 16px 0 0; transition: 0.5s; }
        .pin-card:hover img { transform: scale(1.05); }

        /* Hover Overlay */
        .pin-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.3); display: flex; flex-direction: column;
            justify-content: space-between; padding: 15px; opacity: 0;
            transition: 0.3s; z-index: 2;
        }
        .pin-card:hover .pin-overlay { opacity: 1; }

        /* Buy Now Button Style */
        .buy-btn {
            background: #e60023; color: white; padding: 8px 18px;
            border-radius: 25px; font-weight: bold; align-self: flex-end;
            text-decoration: none; font-size: 14px;
        }
        .buy-btn:hover { background: #ad001a; color: white; }

        /* Product Info Styling (Below Image) */
        .product-info { padding: 10px; background: #fff; }
        .product-info h6 { font-size: 13px; font-weight: 700; margin-bottom: 2px; color: #222; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .price-tag { color: #e60023; font-weight: bold; font-size: 15px; }
        .stars { color: #ffad33; font-size: 10px; margin-bottom: 3px; }

        .top-nav { position: sticky; top: 0; background: white; z-index: 1000; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
        .search-container { background: #efefef; border-radius: 30px; padding: 5px 20px; display: flex; align-items: center; }
        .search-container input { border: none; background: none; width: 100%; padding: 10px; outline: none; font-size: 16px; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <form method="GET">
                        <div class="search-container">
                            <i class="fas fa-search text-muted"></i>
                            <input type="text" name="q" placeholder="Search for style, clothes, luxury..." value="<?php echo @$_GET['q']; ?>">
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-end">
                    <i class="fas fa-bell fa-lg mx-3"></i>
                    <i class="fas fa-comment-dots fa-lg mx-3"></i>
                    <img src="https://ui-avatars.com/api/?name=User" class="rounded-circle" width="35">
                </div>
            </div>
            
            <div class="category-wrapper">
                <a href="shop.php" class="cat-chip <?php echo empty($_GET['q']) ? 'active' : ''; ?>">All</a>
                <a href="shop.php?q=watch" class="cat-chip <?php echo (@$_GET['q']=='watch') ? 'active' : ''; ?>">Watches</a>
                <a href="shop.php?q=jewelry" class="cat-chip <?php echo (@$_GET['q']=='jewelry') ? 'active' : ''; ?>">Jewelry</a>
                <a href="shop.php?q=makeup" class="cat-chip <?php echo (@$_GET['q']=='makeup') ? 'active' : ''; ?>">Makeup</a>
                <a href="shop.php?q=shoes" class="cat-chip <?php echo (@$_GET['q']=='shoes') ? 'active' : ''; ?>">Shoes</a>
                <a href="shop.php?q=dress" class="cat-chip <?php echo (@$_GET['q']=='dress') ? 'active' : ''; ?>">Dresses</a>
                <a href="shop.php?q=bags" class="cat-chip <?php echo (@$_GET['q']=='bags') ? 'active' : ''; ?>">Bags</a>
            </div>
        </div>
    </div>

    <div class="pin-grid">
        <?php
        $search = strtolower(@$_GET['q']);
        $dir = "img/";

        if (is_dir($dir)) {
            $files = array_diff(scandir($dir), array('.', '..'));
            
            foreach ($files as $file) {
                $fileNameLower = strtolower($file);
                
                if (empty($search) || strpos($fileNameLower, $search) !== false) {
                    // Item ka naam saaf karne ke liye logic
                    $cleanName = ucwords(str_replace(['1','2','3','_','.jpg','.png','-'], ' ', $file));
                    $price = rand(1200, 15000); // Random price generate ho rahi hai filhaal

                    echo "
                    <div class='pin-card'>
                        <a href='product_details.php?item=$file&price=$price'>
                            <div class='pin-overlay'>
                                <span class='buy-btn shadow'>Buy Now</span>
                                <div class='text-white'><i class='fas fa-expand-alt'></i></div>
                            </div>
                            <img src='img/{$file}' alt='Fashion Item'>
                        </a>

                        <div class='product-info'>
                            <h6>$cleanName</h6>
                            <div class='stars'>
                                <i class='fas fa-star'></i><i class='fas fa-star'></i><i class='fas fa-star'></i><i class='fas fa-star'></i><i class='fas fa-star-half-alt'></i>
                            </div>
                            <div class='price-tag'>Rs. ".number_format($price)."</div>
                        </div>
                    </div>";
                }
            }
        }
        ?>
    </div>
</div>

</body>
</html>