<?php 
ob_start(); 
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: Login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <meta charset="UTF-8">
    <title>Menu | FeastFinder</title>
    <style>
        :root { --primary: #ff4757; --accent: #e67e22; --shadow: 0 10px 30px rgba(0,0,0,0.3); }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('pic.jpg') no-repeat center center fixed; background-size: cover; min-height: 100vh; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 0 5%; background: #000; height: 70px; position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-transform: uppercase; }
        .container { width: 90%; max-width: 1200px; margin: 40px auto;  }
        .search-wrapper { width: 100%; max-width: 500px; margin: 0 auto 40px; position:relative; display:flex; align-items:center;  }
        .search-wrapper i{position: absolute; left:15px; color:#888; font-size:18px; pointer-events:none}
        #menuSearch { width: 100%; padding: 15px 45px 15px 45px; border-radius: 30px; border: 1px solid; box-shadow: var(--shadow); outline: none; font-size: 1rem;  }
        .restaurant-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .card { background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow); transition: 0.3s; cursor: pointer; }
        .card.hidden { display: none; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        .card img { width: 100%; height: 200px; object-fit: cover; border-bottom: 4px solid var(--accent); }
        .card-body { padding: 20px; text-align: center; }
        .meta { display: flex; justify-content: space-around; font-size: 0.9rem; color: #666; margin-bottom: 15px; }
        .quantity-section { margin: 10px 0; }
        .quantity-section input { padding: 8px; width: 70px; border-radius: 5px; border: 1px solid #ddd; text-align: center; font-weight: bold; }
        button.order-btn { background: var(--accent); color: white; border: none; padding: 12px 24px; border-radius: 25px; cursor: pointer; font-weight: bold; text-transform: uppercase; transition: 0.3s; box-shadow: 0 5px 15px rgba(230, 126, 34, 0.4); }
        button.order-btn:hover { background: var(--primary); transform: translateY(-2px); }
        button.cart-added { background: var(--primary); animation: pulse 1s; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
        /* Cart Sidebar */
        #cart-sidebar { position: fixed; top: 0; right: -400px; width: 400px; height: 100vh; background: white; box-shadow: -5px 0 20px rgba(0,0,0,0.3); transition: right 0.3s; z-index: 2000; padding: 20px; overflow-y: auto; }
        #cart-sidebar.open { right: 0; }
        #cart-toggle { position: fixed; top: 100px; right: 20px; background: var(--primary); color: white; border: none; padding: 15px; border-radius: 50%; cursor: pointer; z-index: 2001; box-shadow: var(--shadow); font-size: 1.2rem; }
        #cart-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        #cart-overlay.active { opacity: 1; visibility: visible; }
        .cart-item { display: flex; gap: 10px; padding: 15px; border-bottom: 1px solid #eee; align-items: center; }
        .cart-item img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .cart-total { font-weight: bold; font-size: 1.4rem; color: var(--primary); text-align: right; margin: 20px 0; padding-top: 15px; border-top: 2px solid var(--primary); }
        .btn-checkout { background: #2ecc71; color: white; width: 100%; padding: 15px; border: none; border-radius: 8px; font-size: 1.1rem; margin-top: 10px; cursor: pointer; font-weight: bold; }
        .btn-clear { background: #e74c3c; }
        footer { background: #000; color: white; text-align: center; padding: 30px 0; margin-top: 40px; }
        @media (max-width: 900px) { .restaurant-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 600px) { .restaurant-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="logo">FeastFinder</div>
        <?php include("./nav.php") ?>
    </header>
    
    <div class="container">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" id="menuSearch" placeholder="🔍 Search food..." onkeyup="filterMenu()">
        </div>
        <div class="restaurant-grid" id="menuGrid">
            <?php
            if ($con && !$con->connect_error) {
                $result = $con->query("SELECT * FROM menu_items ORDER BY id DESC");
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()):
            ?>
            <div class="card" data-name="<?php echo strtolower(htmlspecialchars($row['food_name'] ?? $row['name'])); ?>">
                <img src="uploads/<?php echo htmlspecialchars($row['image_url'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($row['food_name'] ?? $row['name']); ?>" onerror="this.src='pic.jpg'">
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($row['food_name'] ?? $row['name']); ?></h3>
                    <div class="meta">
                        <span>⭐ 4.8</span>
                        <span><?php echo number_format($row['price'], 0); ?> XAF</span>
                    </div>
                    <div class="quantity-section">
                        <label>Qty:</label>
                        <input type="number" class="qty-input" min="1" value="1" data-id="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>">
                    </div>
                    <button class="order-btn" onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['food_name'] ?? $row['name']); ?>', <?php echo $row['price']; ?>)">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
            </div>
            <?php 
                    endwhile;
                } else {
                    echo '<div class="card text-center p-5"><h4>No menu items</h4><a href="admin/menu.php" class="btn btn-primary">Admin add</a></div>';
                }
            } else {
                echo '<div class="card text-center p-5 text-danger"><i class="fas fa-database-slash fa-3x mb-3"></i><h4>Menu unavailable</h4></div>';
            }
            ?>
        </div>
    </div>

    <!-- Cart Sidebar -->
    <button id="cart-toggle" onclick="toggleCart()">
        <i class="fas fa-shopping-cart"></i> (<span id="cart-count">0</span>)
    </button>
    <div id="cart-overlay" onclick="toggleCart()"></div>
    <div id="cart-sidebar">
        <button onclick="toggleCart()" style="float: right; background: none; border: none; font-size: 1.5rem;">×</button>
        <h3>My Cart (<span id="sidebar-count">0</span>)</h3>
        <div id="cart-items">Loading...</div>
        <div class="cart-total">
            <strong>Total: <span id="cart-total">0 XAF</span></strong>
        </div>
        <button class="btn-checkout" onclick="checkout()">Proceed to Checkout</button>
        <button class="btn-checkout btn-clear" onclick="clearCart()">Clear Cart</button>
    </div>

    <script>
        let dbOK = <?php echo $con && !$con->connect_error ? 'true' : 'false'; ?>;
        
        function addToCart(id, name, price) {
            if (!dbOK) return alert('Menu temporarily unavailable');
            
            const btn = event.target;
            const qtyInput = btn.parentNode.querySelector('.qty-input');
            const qty = parseInt(qtyInput.value);
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            btn.disabled = true;
            
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    action: 'add',
                    menu_item_id: id,
                    qty: qty
                })
            })
            .then(res => {
                if (!res.ok) throw new Error('Network error');
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<i class="fas fa-check"></i> Added!';
                    btn.classList.add('cart-added');
                    setTimeout(() => {
                        btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
                        btn.classList.remove('cart-added');
                        btn.disabled = false;
                    }, 1500);
                    updateCartDisplay();
                } else {
                    alert(data.error || 'Cart error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
                }
            })
            .catch(err => {
                alert('Connection error - ' + err.message);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
            });
        }

        function updateCartDisplay() {
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'get_cart'})
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('cart-count').textContent = data.items.length || 0;
                document.getElementById('sidebar-count').textContent = data.items.length || 0;
                document.getElementById('cart-total').textContent = Intl.NumberFormat('fr-FR').format(data.total || 0) + ' XAF';
                
                const itemsDiv = document.getElementById('cart-items');
                if (data.items.length === 0) {
                    itemsDiv.innerHTML = '<div style="text-align:center; padding:30px; color:#666;"><i class="fas fa-shopping-cart" style="font-size:4rem;"></i><p>Cart is empty</p></div>';
                } else {
                    itemsDiv.innerHTML = data.items.map(item => `
                        <div class="cart-item">
                            <img src="uploads/${item.image_url || 'default.jpg'}">
                            <div style="flex:1">
                                <strong>${item.name}</strong>
                                <small style="display:block; color:#666;">${item.quantity} × ${Intl.NumberFormat().format(item.price)} XAF</small>
                            </div>
                            <div style="font-weight:bold; color:var(--primary);">${Intl.NumberFormat().format(item.subtotal)} XAF</div>
                        </div>
                    `).join('');
                }
            }).catch(() => {
                // Silent fail on cart load
            });
        }

        function toggleCart() {
            document.getElementById('cart-sidebar').classList.toggle('open');
            document.getElementById('cart-overlay').classList.toggle('active');
        }

        function checkout() {
            window.location.href = 'orders.php';
        }

        function clearCart() {
            if (confirm('Clear cart?')) {
                fetch('cart.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'clear_cart'})
                }).then(() => updateCartDisplay());
            }
        }

        function filterMenu() {
            const search = document.getElementById('menuSearch').value.toLowerCase();
            document.querySelectorAll('.card').forEach(card => {
                const name = card.dataset.name.toLowerCase();
                card.style.display = name.includes(search) ? '' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (dbOK) updateCartDisplay();
        });
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>
<?php ob_end_flush(); ?>

