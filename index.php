<?php
// 1. SYSTEM CORE: Session & Output Buffering (Must be at the very top)
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '00112';
$db = 'restaurant';

$con = mysqli_connect($host, $user, $pass, $db);

$db_status = true;
if (!$con) {
    $db_status = false;
    $error_msg = mysqli_connect_error();
}

// Fetch menu items from database
$menu_items = [];
$featured_items = [];

if ($db_status) {
    // Fetch all menu items
    $query = "SELECT * FROM menu_items ORDER BY id DESC";
    $result = mysqli_query($con, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $menu_items[] = $row;
            
            // Mark featured items (first 6 items)
            if (count($featured_items) < 6) {
                $featured_items[] = $row;
            }
        }
    }
    
    // If no menu items, use sample data
    if (empty($menu_items)) {
        $featured_items = [
            [
                'id' => 1,
                'food_name' => 'The Burger Barn',
                'description' => 'Beef Burgers • Crispy Fries • Shakes',
                'price' => 2500,
                'image_gallery' => '["1762470998336.Screenshot_20251106-024729.png"]',
                'stock_status' => 'in_stock'
            ],
            [
                'id' => 2,
                'food_name' => 'Mama Put\'s Pasta',
                'description' => 'Italian • Pepperoni Pizza • Lasagna',
                'price' => 3500,
                'image_gallery' => '["1762471093416.Screenshot_20251106-023921.png"]',
                'stock_status' => 'in_stock'
            ],
            [
                'id' => 3,
                'food_name' => 'Camer Delight',
                'description' => 'Traditional • Achu • Eru • Roasted Fish',
                'price' => 4500,
                'image_gallery' => '["camer delights.png"]',
                'stock_status' => 'in_stock'
            ]
        ];
        $menu_items = $featured_items;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>FeastFinder | Home</title>
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    
    <style>
        /* --- PREMIUM CSS DESIGN WITH FULL RESPONSIVENESS --- */
        :root {
            --primary: #ff4757;
            --secondary: #2f3542;
            --white: #ffffff;
            --dark: #1e272e;
            --light: #f1f2f6;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--secondary);
            overflow-x: hidden;
        }

        /* --- Navigation Bar - Responsive --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 5%;
            background: var(--dark);
            min-height: 70px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            flex-wrap: wrap;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--white);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .logo span { color: var(--primary); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            transition: var(--transition);
            padding: 8px 0;
        }

        .nav-links a:hover { color: var(--primary); }

        .user-badge {
            background: var(--primary);
            color: white;
            padding: 6px 15px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
        }

        /* --- Hero Section - Responsive --- */
        .hero {
            min-height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('supply.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 60px 20px;
        }

        .hero h1 { 
            font-size: clamp(1.8rem, 6vw, 3.5rem); 
            margin-bottom: 15px; 
            font-weight: 900;
            line-height: 1.2;
        }
        
        .hero p { 
            font-size: clamp(0.9rem, 3vw, 1.2rem); 
            margin-bottom: 30px; 
            opacity: 0.9;
            padding: 0 20px;
        }

        .search-box {
            background: white;
            padding: 5px;
            border-radius: 50px;
            display: flex;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            flex-wrap: wrap;
        }

        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            padding: 12px 20px;
            font-size: 0.95rem;
            border-radius: 50px;
            min-width: 150px;
        }

        .btn-search {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-search:hover { 
            background: #ff6b81; 
            transform: scale(1.02);
        }

        /* --- Restaurant Grid - Fully Responsive --- */
        .container { 
            padding: 60px 5%; 
        }
        
        .section-header { 
            text-align: center; 
            margin-bottom: 40px; 
        }
        
        .section-header h2 { 
            font-size: clamp(1.8rem, 5vw, 2.5rem); 
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .section-header p {
            font-size: clamp(0.9rem, 3vw, 1rem);
            color: #666;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            cursor: pointer;
        }

        .card:hover { 
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        /* Image Carousel */
        .card-image-carousel {
            position: relative;
            width: 100%;
            overflow: hidden;
            background: #f8f9fa;
        }
        
        .carousel-container {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: thin;
        }
        
        .carousel-container::-webkit-scrollbar {
            height: 4px;
        }
        
        .carousel-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .carousel-container::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        
        .carousel-slide {
            flex: 0 0 100%;
            scroll-snap-align: start;
            min-height: 200px;
        }
        
        .carousel-slide img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        
        .carousel-nav {
            position: absolute;
            bottom: 10px;
            right: 10px;
            display: flex;
            gap: 5px;
            z-index: 10;
        }
        
        .carousel-nav-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(0,0,0,0.6);
            color: white;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        .carousel-nav-btn:hover {
            background: var(--primary);
        }
        
        .image-counter {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0,0,0,0.6);
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 10px;
            z-index: 10;
        }
        
        .card-content { 
            padding: 20px; 
        }
        
        .card-content h3 { 
            margin-bottom: 8px; 
            font-size: clamp(1.1rem, 4vw, 1.3rem);
            font-weight: 700;
        }
        
        .description { 
            color: #7f8c8d; 
            font-size: 0.85rem; 
            margin-bottom: 12px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .quantity-section {
            margin: 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
        }
        
        .quantity-section label {
            font-weight: 600;
            color: #666;
        }
        
        .quantity-section input {
            padding: 8px;
            width: 70px;
            border-radius: 8px;
            border: 1px solid #ddd;
            text-align: center;
            font-weight: bold;
            font-size: 1rem;
        }
        
        .footer-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
            padding-top: 12px;
            margin-top: 8px;
            font-weight: bold;
        }

        .price {
            color: var(--primary);
            font-size: 1.2rem;
            font-weight: 800;
        }
        
        .stock-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .stock-in-stock {
            background: #d4edda;
            color: #155724;
        }
        
        .stock-low-stock {
            background: #fff3cd;
            color: #856404;
        }
        
        .stock-out-of-stock {
            background: #f8d7da;
            color: #721c24;
        }

        .order-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
            width: 100%;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .order-btn:hover {
            background: #ff6b81;
            transform: translateY(-2px);
        }
        
        .order-btn.cart-added {
            background: #2ecc71;
            animation: pulse 0.5s;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Cart Sidebar */
        #cart-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary);
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 50px;
            cursor: pointer;
            z-index: 2001;
            box-shadow: var(--shadow);
            font-size: 1.2rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
        }
        
        #cart-toggle:hover {
            transform: scale(1.05);
            background: #ff6b81;
        }
        
        #cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 20px rgba(0,0,0,0.3);
            transition: right 0.3s;
            z-index: 2000;
            padding: 20px;
            overflow-y: auto;
        }
        
        #cart-sidebar.open {
            right: 0;
        }
        
        #cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        
        #cart-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .cart-item {
            display: flex;
            gap: 10px;
            padding: 15px;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        
        .cart-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .cart-total {
            font-weight: bold;
            font-size: 1.4rem;
            color: var(--primary);
            text-align: right;
            margin: 20px 0;
            padding-top: 15px;
            border-top: 2px solid var(--primary);
        }
        
        .btn-checkout {
            background: #2ecc71;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            margin-top: 10px;
            cursor: pointer;
            font-weight: bold;
            transition: var(--transition);
        }
        
        .btn-checkout:hover {
            background: #27ae60;
            transform: translateY(-2px);
        }
        
        .btn-clear {
            background: #e74c3c;
        }
        
        .btn-clear:hover {
            background: #c0392b;
        }
        
        /* Error Message */
        .db-error {
            background: #eb4d4b;
            color: white;
            text-align: center;
            padding: 12px;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 9999;
            font-size: 14px;
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 40px 20px;
            margin-top: 40px;
        }
        
        footer p {
            font-size: clamp(0.8rem, 3vw, 0.9rem);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            grid-column: 1 / -1;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            margin-bottom: 10px;
        }
        
        /* Responsive Breakpoints */
        @media (max-width: 768px) {
            .navbar {
                padding: 10px 5%;
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-links {
                justify-content: center;
                gap: 15px;
            }
            
            .hero {
                min-height: 50vh;
                padding: 40px 20px;
            }
            
            .search-box {
                width: 100%;
            }
            
            .grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .carousel-slide img {
                height: 250px;
            }
            
            .container {
                padding: 40px 5%;
            }
            
            #cart-sidebar {
                width: 100%;
                right: -100%;
            }
            
            #cart-toggle {
                bottom: 20px;
                right: 20px;
                padding: 12px 18px;
                font-size: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .logo {
                font-size: 1.2rem;
            }
            
            .nav-links a {
                font-size: 0.75rem;
            }
            
            .user-badge {
                padding: 4px 12px;
                font-size: 0.75rem;
            }
            
            .carousel-slide img {
                height: 220px;
            }
            
            .card-content {
                padding: 15px;
            }
            
            .price {
                font-size: 1rem;
            }
            
            .order-btn {
                padding: 10px 20px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

    <?php if (!$db_status): ?>
        <div class="db-error">
            ⚠️ Database Connection Error: <?php echo $error_msg; ?>. Please ensure XAMPP MySQL is running.
        </div>
    <?php endif; ?>

    <header class="navbar">
        <a href="index.php" class="logo">FEAST<span>FINDER</span></a>
        
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="Menu.php">Menu</a>
            <a href="orders.php">My Orders</a>

            <?php if (isset($_SESSION['user_name'])): ?>
                <div class="user-badge">
                    👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </div>
                <a href="logout.php" style="color: var(--primary); font-size: 0.7rem;">Logout</a>
            <?php else: ?>
                <a href="Login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <section class="hero">
        <h1>Freshly Made. Delivered Fast.</h1>
        <p>Order from the best local restaurants in your neighborhood.</p>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="What are you craving today?" onkeyup="filterMenu()">
            <button class="btn-search" onclick="window.location.href='Menu.php'">Browse Menu</button>
        </div>
    </section>

    <main class="container">
        <div class="section-header">
            <h2>Popular Near You</h2>
            <p>Hand-picked deliciousness delivered to your door.</p>
        </div>

        <div class="grid" id="menuGrid">
            <?php if (!empty($featured_items)): ?>
                <?php foreach($featured_items as $index => $item): 
                    $images = [];
                    if (isset($item['image_gallery']) && $item['image_gallery']) {
                        $images = json_decode($item['image_gallery'], true);
                    }
                    if (empty($images)) {
                        $primary_image = 'uploads/' . ($item['image_url'] ?? 'default.jpg');
                    } else {
                        $primary_image = $images[0];
                    }
                    $image_count = count($images);
                ?>
                <div class="card" data-name="<?php echo strtolower(htmlspecialchars($item['food_name'] ?? '')); ?>">
                    <div class="card-image-carousel">
                        <div class="carousel-container" id="carousel-<?php echo $index; ?>">
                            <?php if (!empty($images)): ?>
                                <?php foreach($images as $image): ?>
                                    <div class="carousel-slide">
                                        <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($item['food_name'] ?? 'Menu Item'); ?>">
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="carousel-slide">
                                    <img src="<?php echo $primary_image; ?>" alt="<?php echo htmlspecialchars($item['food_name'] ?? 'Menu Item'); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($image_count > 1): ?>
                            <div class="carousel-nav">
                                <button class="carousel-nav-btn" onclick="scrollCarousel('carousel-<?php echo $index; ?>', -1)">
                                    ◀
                                </button>
                                <button class="carousel-nav-btn" onclick="scrollCarousel('carousel-<?php echo $index; ?>', 1)">
                                    ▶
                                </button>
                            </div>
                            <div class="image-counter" id="counter-<?php echo $index; ?>">
                                1 / <?php echo $image_count; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($item['food_name'] ?? 'Menu Item'); ?></h3>
                        <p class="description"><?php echo htmlspecialchars($item['description'] ?? 'Delicious meal prepared with fresh ingredients'); ?></p>
                        
                        <div class="quantity-section">
                            <label>Quantity:</label>
                            <input type="number" class="qty-input" min="1" value="1" data-id="<?php echo $item['id']; ?>" data-price="<?php echo $item['price']; ?>">
                        </div>
                        
                        <div class="footer-card">
                            <span class="price"><?php echo number_format($item['price'] ?? 0); ?> FCFA</span>
                            <?php if (isset($item['stock_status'])): ?>
                                <span class="stock-badge stock-<?php echo $item['stock_status']; ?>">
                                    <?php 
                                    $status_text = [
                                        'in_stock' => '✓ In Stock',
                                        'low_stock' => '⚠ Low Stock',
                                        'out_of_stock' => '✗ Out of Stock'
                                    ];
                                    echo $status_text[$item['stock_status']] ?? 'In Stock';
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <button class="order-btn" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo addslashes($item['food_name']); ?>', <?php echo $item['price']; ?>, this)">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i>🍽️</i>
                    <h3>No Menu Items Available</h3>
                    <p>Check back soon for delicious meals!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Cart Sidebar -->
    <button id="cart-toggle" onclick="toggleCart()">
        <i class="fas fa-shopping-cart"></i> Cart (<span id="cart-count">0</span>)
    </button>
    <div id="cart-overlay" onclick="toggleCart()"></div>
    <div id="cart-sidebar">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3>My Cart (<span id="sidebar-count">0</span>)</h3>
            <button onclick="toggleCart()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">×</button>
        </div>
        <div id="cart-items">Loading...</div>
        <div class="cart-total">
            <strong>Total: <span id="cart-total">0 FCFA</span></strong>
        </div>
        <button class="btn-checkout" onclick="checkout()">
            <i class="fas fa-credit-card"></i> Proceed to Checkout
        </button>
        <button class="btn-checkout btn-clear" onclick="clearCart()">
            <i class="fas fa-trash"></i> Clear Cart
        </button>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> FeastFinder. Designed for HND Project by Anni.</p>
        <p style="margin-top: 10px; font-size: 0.8rem;">Delivering happiness to your doorstep</p>
    </footer>

    <script>
        let dbOK = <?php echo $db_status ? 'true' : 'false'; ?>;
        
        // Carousel scrolling function
        function scrollCarousel(containerId, direction) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const slideWidth = container.clientWidth;
            const scrollAmount = slideWidth * direction;
            container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            
            setTimeout(() => {
                const scrollLeft = container.scrollLeft;
                const currentIndex = Math.round(scrollLeft / slideWidth);
                const counterId = containerId.replace('carousel-', 'counter-');
                const counter = document.getElementById(counterId);
                if (counter) {
                    const totalSlides = container.children.length;
                    counter.textContent = (currentIndex + 1) + ' / ' + totalSlides;
                }
            }, 300);
        }
        
        // Update counter on scroll
        document.querySelectorAll('.carousel-container').forEach(container => {
            container.addEventListener('scroll', function() {
                const slideWidth = this.clientWidth;
                const scrollLeft = this.scrollLeft;
                const currentIndex = Math.round(scrollLeft / slideWidth);
                const counterId = this.id.replace('carousel-', 'counter-');
                const counter = document.getElementById(counterId);
                if (counter) {
                    const totalSlides = this.children.length;
                    counter.textContent = (currentIndex + 1) + ' / ' + totalSlides;
                }
            });
        });
        
        // Filter menu items based on search
        function filterMenu() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const grid = document.getElementById('menuGrid');
            const cards = grid.getElementsByClassName('card');
            
            let visibleCount = 0;
            
            for (let i = 0; i < cards.length; i++) {
                const card = cards[i];
                const name = card.getAttribute('data-name') || '';
                if (name.includes(filter)) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            }
            
            // Show empty state if no results
            const existingEmpty = document.querySelector('.empty-state');
            if (visibleCount === 0 && cards.length > 0) {
                if (!existingEmpty || existingEmpty.parentElement !== grid) {
                    if (existingEmpty && existingEmpty.parentElement !== grid) {
                        existingEmpty.remove();
                    }
                    const noResults = document.createElement('div');
                    noResults.className = 'empty-state';
                    noResults.innerHTML = '<i>🔍</i><h3>No Results Found</h3><p>Try a different search term</p>';
                    grid.appendChild(noResults);
                }
            } else if (existingEmpty && existingEmpty.parentElement === grid && visibleCount > 0) {
                existingEmpty.remove();
            }
        }
        
        // Add to Cart function
        function addToCart(id, name, price, button) {
            if (!dbOK) {
                alert('Menu temporarily unavailable');
                return;
            }
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                if (confirm('Please login to add items to cart. Go to login page?')) {
                    window.location.href = 'Login.php';
                }
                return;
            <?php endif; ?>
            
            // Get quantity from the specific card
            const card = button.closest('.card');
            const qtyInput = card.querySelector('.qty-input');
            const qty = parseInt(qtyInput.value);
            
            // Validate quantity
            if (isNaN(qty) || qty < 1) {
                alert('Please enter a valid quantity');
                return;
            }
            
            // Show loading state
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            button.disabled = true;
            
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    action: 'add',
                    menu_item_id: id,
                    qty: qty
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    button.innerHTML = '<i class="fas fa-check"></i> Added!';
                    button.classList.add('cart-added');
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.classList.remove('cart-added');
                        button.disabled = false;
                    }, 1500);
                    updateCartDisplay();
                } else {
                    alert(data.error || 'Failed to add to cart');
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Connection error - ' + err.message);
                button.innerHTML = originalHTML;
                button.disabled = false;
            });
        }
        
        // Update cart display
        function updateCartDisplay() {
            <?php if (isset($_SESSION['user_id'])): ?>
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'get_cart'})
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const cartCount = data.items ? data.items.length : 0;
                    document.getElementById('cart-count').textContent = cartCount;
                    document.getElementById('sidebar-count').textContent = cartCount;
                    document.getElementById('cart-total').textContent = (data.total || 0).toLocaleString() + ' FCFA';
                    
                    const itemsDiv = document.getElementById('cart-items');
                    if (!data.items || data.items.length === 0) {
                        itemsDiv.innerHTML = '<div style="text-align:center; padding:30px; color:#666;"><i class="fas fa-shopping-cart" style="font-size:4rem;"></i><p>Your cart is empty</p><p style="font-size:0.8rem;">Add some delicious items!</p></div>';
                    } else {
                        itemsDiv.innerHTML = data.items.map(item => `
                            <div class="cart-item">
                                <img src="${item.image_url ? 'uploads/' + item.image_url : 'https://via.placeholder.com/60'}" onerror="this.src='https://via.placeholder.com/60'">
                                <div style="flex:1">
                                    <strong>${item.name}</strong>
                                    <small style="display:block; color:#666;">${item.quantity} × ${item.price.toLocaleString()} FCFA</small>
                                </div>
                                <div style="font-weight:bold; color:var(--primary);">${item.subtotal.toLocaleString()} FCFA</div>
                                <button onclick="removeCartItem(${item.id})" style="background:none; border:none; color:#e74c3c; cursor:pointer; font-size:1.2rem;">×</button>
                            </div>
                        `).join('');
                    }
                }
            }).catch(err => {
                console.error('Cart update error:', err);
                document.getElementById('cart-items').innerHTML = '<div style="text-align:center; padding:30px; color:#666;">Unable to load cart</div>';
            });
            <?php else: ?>
                document.getElementById('cart-count').textContent = '0';
                document.getElementById('sidebar-count').textContent = '0';
                document.getElementById('cart-total').textContent = '0 FCFA';
                document.getElementById('cart-items').innerHTML = '<div style="text-align:center; padding:30px; color:#666;"><i class="fas fa-shopping-cart" style="font-size:4rem;"></i><p>Please login to view cart</p><a href="Login.php" class="btn-checkout" style="display:inline-block; margin-top:10px; text-decoration:none;">Login</a></div>';
            <?php endif; ?>
        }
        
        // Remove cart item
        function removeCartItem(cartId) {
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    action: 'remove_item',
                    cart_id: cartId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateCartDisplay();
                } else {
                    alert('Failed to remove item');
                }
            });
        }
        
        // Toggle cart sidebar
        function toggleCart() {
            const sidebar = document.getElementById('cart-sidebar');
            const overlay = document.getElementById('cart-overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            if (sidebar.classList.contains('open')) {
                updateCartDisplay();
            }
        }
        
        // Checkout function
        function checkout() {
            window.location.href = 'orders.php';
        }
        
        // Clear cart function
        function clearCart() {
            if (confirm('Clear your entire cart?')) {
                fetch('cart.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'clear_cart'})
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        updateCartDisplay();
                    } else {
                        alert('Failed to clear cart');
                    }
                });
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            if (dbOK) {
                updateCartDisplay();
            }
        });
        
        // Add touch support for mobile carousel
        let touchStartX = 0;
        let touchEndX = 0;
        
        document.querySelectorAll('.carousel-container').forEach(container => {
            container.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            });
            
            container.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchEndX - touchStartX;
                const containerId = container.id;
                if (Math.abs(diff) > 50) {
                    if (diff > 0) {
                        scrollCarousel(containerId, -1);
                    } else {
                        scrollCarousel(containerId, 1);
                    }
                }
            });
        });
    </script>
</body>
</html>
<?php
ob_end_flush();
?>