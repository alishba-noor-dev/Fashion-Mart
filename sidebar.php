<div class="sidebar" style="height: 100vh; width: 250px; position: fixed; background: #2c3e50; color: white; display: flex; flex-direction: column; overflow: hidden;">
    
    <div class="text-center py-4" style="background: #2c3e50; z-index: 10;">
        <h4 class="fw-bold m-0">FASHION MART</h4>
        <hr style="background: white; opacity: 0.1; margin: 20px 0 0 0;">
    </div>
    
    <div style="flex: 1; overflow-y: scroll; overflow-x: hidden; padding-bottom: 20px;">
        <ul class="nav flex-column px-3">
            <li class="nav-item mb-1">
                <a href="index.php" class="nav-link text-white"><i class="fa fa-gauge me-2"></i> Dashboard</a>
            </li>
            
            <li class="nav-item mb-2">
                <a href="pos.php" class="nav-link text-white bg-success rounded mt-2 shadow-sm"><i class="fa fa-shopping-cart me-2"></i> POS (Billing)</a>
            </li>
            
            <li class="nav-item mb-1">
                <a href="inventory.php" class="nav-link text-white"><i class="fa fa-boxes me-2"></i> Inventory/Stock</a>
            </li>

            <li class="nav-item mb-1">
    <a href="shop.php" class="nav-link text-white"><i class="fa fa-layer-group me-2"></i> Product Catalog</a>
</li>
 
<a href="admin_orders.php" class="nav-link text-white">
    <i class="fas fa-list-alt me-2"></i> View Orders
</a> 

            <li class="nav-item mb-1">
                <a href="category.php" class="nav-link text-white"><i class="fa fa-tags me-2"></i> Categories</a>
            </li>
            
            <li class="nav-item mb-1">
                <a href="add_product.php" class="nav-link text-white"><i class="fa fa-plus-circle me-2"></i> Add Product</a>
            </li>
            
            <li class="nav-item mb-1">
                <a href="expenses.php" class="nav-link text-white"><i class="fa fa-wallet me-2"></i> Expenses</a>
            </li>
            
            <li class="nav-item mb-1">
                <a href="reports.php" class="nav-link text-white"><i class="fa fa-chart-bar me-2"></i> Monthly Reports</a>
            </li>

            <li class="nav-item mb-1">
    <a href="profit_loss.php" class="nav-link text-white"><i class="fa fa-chart-line me-2"></i> Profit/Loss Report</a>
</li>
            
            <li class="nav-item mb-1">
                <a href="sales_history.php" class="nav-link text-white"><i class="fa fa-history me-2"></i> Sales History</a>
            </li>
            
            <li class="nav-item mt-2 border-top border-secondary pt-3">
                <a href="logout.php" class="nav-link text-danger"><i class="fa fa-power-off me-2"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>

<style>
    /* Standard Scrollbar ko customize karna taake sidebar clean lage */
    div::-webkit-scrollbar {
        width: 8px; /* Standard width */
    }
    div::-webkit-scrollbar-track {
        background: #2c3e50; 
    }
    div::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.2); 
        border-radius: 4px;
    }
    div::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.4); 
    }
    .nav-link:hover {
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
    }
</style>