<?php 
ob_start();
session_start();
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart & Checkout | FeastFinder</title>
    <style>
        :root { --primary: #ff4757; --secondary: #2f3542; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('supply.jpg'); background-size: cover; background-attachment: fixed; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 0 5%; background: #000; height: 70px; position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-transform: uppercase; }
        .container { max-width: 1200px; margin: 40px auto; padding: 30px; background: rgba(255,255,255,0.98); border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: grid; grid-template-columns: 1fr 400px; gap: 30px; }
        .cart-section { }
        .checkout-section { border-left: 3px solid var(--primary); padding-left: 20px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f8f9fa; margin-bottom: 10px; border-radius: 8px; }
        .btn { padding: 10px 20px; border-radius: 5px; font-weight: bold; cursor: pointer; text-decoration: none; border: none; font-size: 14px; display: inline-block; margin: 5px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-success { background: #2ecc71; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .total { font-size: 1.5rem; font-weight: bold; color: var(--primary); text-align: right; margin-top: 20px; border-top: 2px solid #eee; padding-top: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        #receipt { display: none; max-width: 400px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: var(--shadow); }
        @media (max-width: 768px) { .container { grid-template-columns: 1fr; gap: 20px; } }
        @media print { body * { visibility: hidden; } #receipt, #receipt * { visibility: visible; } #receipt { position: absolute; left: 0; top: 0; } }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="logo">FeastFinder</div>
        <?php include("./nav.php") ?>
    </header>
    
    <div class="container">
        <div class="cart-section">
            <h1>My Cart</h1>
            <div id="cart-list">
                <p>Loading cart...</p>
            </div>
            <div class="total">
                Grand Total: <span id="grand-total">0 XAF</span>
            </div>
            <div>
                <button class="btn btn-danger" onclick="clearCart()">Clear Cart</button>
                <a href="menu.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        </div>
        
        <div class="checkout-section">
            <h2>Checkout</h2>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <p><a href="Login.php">Login</a> to checkout.</p>
            <?php else: ?>
                <form id="checkout-form">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" id="checkout-name" value="<?php echo $_SESSION['user_name'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" id="checkout-phone" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea id="checkout-address" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success" style="width: 100%;">Place Order</button>
                </form>
                <div id="receipt"></div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function loadCart() {
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'get_cart'})
            })
            .then(res => res.json())
            .then(data => {
                const cartList = document.getElementById('cart-list');
                const grandTotal = document.getElementById('grand-total');
                
                if (data.items.length === 0) {
                    cartList.innerHTML = '<p>Your cart is empty. <a href="menu.php">Add items</a>.</p>';
                    grandTotal.textContent = '0 XAF';
                    return;
                }
                
                cartList.innerHTML = data.items.map(item => `
                    <div class="cart-item">
                        <div>
                            <strong>${item.name}</strong> 
                            <small>x${item.quantity}</small>
                        </div>
                        <div>
                            <small>${new Intl.NumberFormat().format(item.price)} XAF each</small>
                        </div>
                        <div style="font-weight: bold;">
                            ${new Intl.NumberFormat().format(item.subtotal)} XAF
                        </div>
                    </div>
                `).join('');
                
                grandTotal.textContent = new Intl.NumberFormat().format(data.total) + ' XAF';
            });
        }

        document.getElementById('checkout-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('name', document.getElementById('checkout-name').value);
            formData.append('phone', document.getElementById('checkout-phone').value);
            formData.append('address', document.getElementById('checkout-address').value);
            
            fetch('checkout.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(receipt => {
                document.getElementById('receipt').innerHTML = receipt;
                document.getElementById('receipt').style.display = 'block';
                loadCart(); // Refresh cart (should be empty)
            });
        });

        function clearCart() {
            if (confirm('Clear cart?')) {
                fetch('cart.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'clear_cart'})
                }).then(() => loadCart());
            }
        }

        // Print receipt
        function printReceipt() {
            window.print();
        }

        document.addEventListener('DOMContentLoaded', loadCart);
    </script>
</body>
</html>
<?php ob_end_flush(); ?>

