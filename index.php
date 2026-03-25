<?php
// 1. SYSTEM CORE: Session & Output Buffering (Must be at the very top)
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. DATABASE CONNECTION
// Change these settings if you have a password on your XAMPP
$host = "localhost";
$user = "root";
$pass = "00112"; 
$dbname = "restaurant";

$con = new mysqli($host, $user, $pass, $dbname);

$db_status = true;
if ($con->connect_error) {
    $db_status = false;
    $error_msg = $con->connect_error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeastFinder | Home</title>
    
    <style>
        /* --- PREMIUM CSS DESIGN --- */
        :root {
            --primary: #ff4757;
            --secondary: #2f3542;
            --white: #ffffff;
            --dark: #1e272e;
            --light: #f1f2f6;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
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

        /* --- Navigation Bar --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 8%;
            background: var(--dark);
            height: 80px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .logo {
            font-size: 1.6rem;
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
            gap: 30px;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .nav-links a:hover { color: var(--primary); }

        .user-badge {
            background: var(--primary);
            color: white;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
        }

        /* --- Hero Section --- */
        .hero {
            height: 75vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('supply.jpg'); /* Make sure this image is in your hnd folder */
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }

        .hero h1 { font-size: clamp(2.5rem, 6vw, 4rem); margin-bottom: 15px; font-weight: 900; }
        .hero p { font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9; }

        .search-box {
            background: white;
            padding: 8px;
            border-radius: 50px;
            display: flex;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            padding: 15px 25px;
            font-size: 1rem;
            border-radius: 50px;
        }

        .btn-search {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0 35px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-search:hover { background: #ff6b81; transform: scale(1.05); }

        /* --- Restaurant Grid --- */
        .container { padding: 80px 8%; }
        .section-header { text-align: center; margin-bottom: 50px; }
        .section-header h2 { font-size: 2.5rem; color: var(--dark); }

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
            transition: 0.4s;
        }

        .card:hover { transform: translateY(-15px); }
        .card img { width: 100%; height: 230px; object-fit: cover; }
        .card-content { padding: 25px; }
        .card-content h3 { margin-bottom: 10px; font-size: 1.4rem; }
        .cuisine { color: #7f8c8d; font-size: 0.9rem; margin-bottom: 15px; }
        
        .footer-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
            padding-top: 15px;
            font-weight: bold;
        }

        .rating { color: #f1c40f; }

        /* --- Error Message --- */
        .db-error {
            background: #eb4d4b;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 9999;
        }
    </style>
</head>
<body>

    <?php if (!$db_status): ?>
        <div class="db-error">
            <!-- ⚠️ Database Error: <?php echo $error_msg; ?>. Ensure XAMPP MySQL is ON. -->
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
            <input type="text" placeholder="What are you craving today?">
            <button class="btn-search" onclick="window.location.href='Menu.php'">Search</button>
        </div>
    </section>

    <main class="container">
        <div class="section-header">
            <h2>Popular Near You</h2>
            <p>Hand-picked deliciousness delivered to your door.</p>
        </div>

        <div class="grid">
            <div class="card">
                <img src="1762470998336.Screenshot_20251106-024729.png" alt="Burgers">
                <div class="card-content">
                    <h3>The Burger Barn</h3>
                    <p class="cuisine">Beef Burgers • Crispy Fries • Shakes</p>
                    <div class="footer-card">
                        <span class="rating">★ 4.8</span>
                        <span>25-35 min</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <img src="1762471093416.Screenshot_20251106-023921.png" alt="Pizza">
                <div class="card-content">
                    <h3>Mama Put's Pasta</h3>
                    <p class="cuisine">Italian • Pepperoni Pizza • Lasagna</p>
                    <div class="footer-card">
                        <span class="rating">★ 4.9</span>
                        <span>15-25 min</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <img src="camer delights.png" alt="Local">
                <div class="card-content">
                    <h3>Camer Delight</h3>
                    <p class="cuisine">Traditional • Achu • Eru • Roasted Fish</p>
                    <div class="footer-card">
                        <span class="rating">★ 4.5</span>
                        <span>40-50 min</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer style="background: var(--dark); color: white; text-align: center; padding: 50px 0;">
        <p>&copy; <?php echo date("Y"); ?> FeastFinder. Designed for HND Project by Anni.</p>
    </footer>

</body>
</html>
<?php
ob_end_flush();
?>