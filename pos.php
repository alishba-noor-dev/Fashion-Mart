<?php
include 'db.php';
// Ek temporary Invoice Number generate karte hain
$invoice_no = "INV-" . rand(10000, 99999);
?>

<!DOCTYPE html>
<html>
<head>
    <title>POS System | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f1f3f6; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 20px; }
        
        .pos-card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
            background: white; 
            min-height: 85vh; 
            height: auto; 
        }
        
        .bill-section { border-left: 2px solid #f1f3f6; height: 100%; padding: 20px; background: #fff; }
        .product-item { cursor: pointer; transition: 0.2s; border: 1px solid #eee; margin-bottom: 10px; border-radius: 10px; }
        .product-item:hover { background: #f8f9fa; border-color: #2c3e50; }
        #cartTable { font-size: 0.9rem; }
        .total-box { background: #2c3e50; color: white; padding: 20px; border-radius: 15px; margin-top: 20px; }
        .cursor-pointer { cursor: pointer; }

        #productList { 
            height: calc(85vh - 180px); 
            overflow-y: auto; 
            padding: 5px; 
            overflow-x: hidden;
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="row g-3">
        <div class="col-md-7">
            <div class="pos-card p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="fw-bold"><i class="fa fa-shopping-cart text-success"></i> Billing Terminal</h4>
                    <span class="badge bg-dark p-2">Invoice: <?php echo $invoice_no; ?></span>
                </div>
                
                <div class="input-group mb-4 shadow-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-primary"></i></span>
                    <input type="text" id="barcodeSearch" class="form-control" placeholder="Type Product Name (e.g. Ring, Watch...)" autocomplete="off">
                </div>

                <div id="productList">
                    <?php
                    $products = mysqli_query($conn, "SELECT * FROM products WHERE stock_qty > 0");
                    while($p = mysqli_fetch_assoc($products)){
                        echo "
                        <div class='product-item p-3 d-flex justify-content-between align-items-center' 
                             onclick='addToCart({$p['id']}, \"{$p['product_name']}\", {$p['sale_price']}, {$p['stock_qty']})'>
                            <div class='product-info'>
                                <h6 class='mb-0 fw-bold product-name'>{$p['product_name']}</h6>
                                <small class='text-muted'>Stock: {$p['stock_qty']} | Rs. {$p['sale_price']}</small>
                            </div>
                            <button class='btn btn-sm btn-primary'><i class='fa fa-plus'></i></button>
                        </div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="pos-card bill-section shadow-sm d-flex flex-column">
                <h5 class="fw-bold mb-3">Current Order</h5>
                
                <div class="row g-2 mb-3 bg-light p-2 rounded">
                    <div class="col-md-6">
                        <label class="small fw-bold">Customer Name</label>
                        <input type="text" id="cust_name" class="form-control form-control-sm" placeholder="Guest">
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold">Phone Number</label>
                        <input type="text" id="cust_phone" class="form-control form-control-sm" placeholder="03xx-xxxxxxx">
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-check form-switch p-2 rounded border bg-white shadow-sm d-flex align-items-center justify-content-between">
                            <label class="form-check-label fw-bold text-danger mb-0 ms-4" for="is_credit">
                                <i class="fa fa-book me-1"></i> Add to Ledger (Udhaar)?
                            </label>
                            <input class="form-check-input me-2" type="checkbox" id="is_credit" style="transform: scale(1.3); cursor:pointer;">
                        </div>
                    </div>
                </div>
                
                <div class="flex-grow-1" style="overflow-y: auto; max-height: 40vh;">
                    <table class="table" id="cartTable">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                        </tbody>
                    </table>
                </div>

                <div class="total-box">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="subtotal">Rs 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 align-items-center">
                        <span>Discount (Rs):</span>
                        <input type="number" id="discountInput" class="form-control form-control-sm" style="width: 80px;" value="0" onkeyup="updateCart()" onchange="updateCart()">
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-top pt-2">
                        <h4 class="fw-bold">Total:</h4>
                        <h4 class="fw-bold" id="grandTotal">Rs 0.00</h4>
                    </div>
                    <button class="btn btn-light w-100 fw-bold p-3" id="checkoutBtn" onclick="checkout()">
                        <i class="fa fa-check-circle me-2 text-success"></i> COMPLETE SALE & PRINT
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];

document.getElementById('barcodeSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let items = document.querySelectorAll('.product-item');
    
    items.forEach(item => {
        let name = item.querySelector('.product-name').innerText.toLowerCase();
        if (name.includes(filter)) {
            item.style.setProperty('display', 'flex', 'important');
        } else {
            item.style.setProperty('display', 'none', 'important');
        }
    });
});

function addToCart(id, name, price, stock) {
    let item = cart.find(i => i.id === id);
    if(item) {
        if(item.qty < stock) {
            item.qty++;
        } else {
            alert("Stock limit reached!");
        }
    } else {
        cart.push({id: id, name: name, price: price, qty: 1, maxStock: stock});
    }
    updateCart();
}

function updateCart() {
    let html = "";
    let subtotal = 0;
    cart.forEach((item, index) => {
        let sub = item.price * item.qty;
        subtotal += sub;
        html += `
            <tr>
                <td>${item.name}</td>
                <td><input type="number" value="${item.qty}" style="width:50px" onchange="changeQty(${index}, this.value)"></td>
                <td>${item.price}</td>
                <td>${sub.toFixed(2)}</td>
                <td><i class="fa fa-times text-danger cursor-pointer" onclick="removeItem(${index})"></i></td>
            </tr>
        `;
    });

    let discountVal = parseFloat(document.getElementById('discountInput').value) || 0;
    let finalTotal = subtotal - discountVal;

    document.getElementById('cartBody').innerHTML = html;
    document.getElementById('subtotal').innerText = "Rs " + subtotal.toFixed(2);
    document.getElementById('grandTotal').innerText = "Rs " + finalTotal.toFixed(2);
}

function changeQty(index, val) {
    val = parseInt(val);
    if(val > 0) {
        if(val <= cart[index].maxStock) {
            cart[index].qty = val;
        } else {
            alert("Sirf " + cart[index].maxStock + " items stock mein hain!");
            cart[index].qty = cart[index].maxStock;
        }
        updateCart();
    }
}

function removeItem(index) {
    cart.splice(index, 1);
    updateCart();
}

function checkout() {
    if(cart.length == 0) {
        alert("Cart khali hai! Pehle items add karein.");
        return;
    }

    let subtotalBill = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    let discountAmt = parseFloat(document.getElementById('discountInput').value) || 0;
    let finalBill = subtotalBill - discountAmt;
    
    let c_name = document.getElementById('cust_name').value || "Guest";
    let c_phone = document.getElementById('cust_phone').value || "";
    // NAYA: Checkbox ki value pakarna
    let isCredit = document.getElementById('is_credit').checked;

    let btn = document.getElementById('checkoutBtn');
    btn.disabled = true;
    btn.innerHTML = "<i class='fa fa-spinner fa-spin me-2'></i> PROCESSING...";

    fetch('save_sale.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            cart: cart, 
            total: finalBill,
            discount: discountAmt,
            customer_name: c_name,
            customer_phone: c_phone,
            is_credit: isCredit // NAYA: PHP ko bhejna
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            alert("✅ Sale Successful! Invoice: " + data.invoice);
            window.location.reload(); 
        } else {
            alert("❌ Error: " + data.message);
            btn.disabled = false;
            btn.innerHTML = "COMPLETE SALE & PRINT";
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Connection Error!");
        btn.disabled = false;
    });
}
</script>

</body>
</html>