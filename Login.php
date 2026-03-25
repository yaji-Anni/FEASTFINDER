<?php 
// 1. MUST BE AT THE VERY TOP to prevent errors
ob_start(); 
include 'config.php'; 
// Note: session_start() is usually already in your config.php now

$message = "";
$show_welcome = false; 

// --- LOGIN LOGIC ---
if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name']; 
            $_SESSION['role'] = $user['role'];
            $show_welcome = true; 
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No account found. Please Sign Up first.";
    }
}

// --- SIGN UP LOGIC ---
if (isset($_POST['signup_btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password_plain = $_POST['password'];

    // 8 Digits, Letters, Numbers, and Figures check
    $pattern = '/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/';

    if (!preg_match($pattern, $password_plain)) {
        $message = "Password must be 8+ chars with letters, numbers, and symbols!";
    } else {
        $password_hashed = $password_plain;

        $checkEmail = mysqli_prepare($conn, "SELECT email FROM users WHERE email = ?");
        mysqli_stmt_bind_param($checkEmail, "s", $email);
        mysqli_stmt_execute($checkEmail);
        mysqli_stmt_store_result($checkEmail);

        if (mysqli_stmt_num_rows($checkEmail) > 0) {
            $message = "Email already registered!";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, address, phone, email, password) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $name, $address, $phone, $email, $password_hashed);
            
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Account created! Now login to confirm it\'s you.'); window.location.href='Login.php';</script>";
                exit();
            } else {
                $message = "Error creating account.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeastFinder | Join Us</title>
    <style>
        /* Modernized Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('pinbg2.jpg'); background-size: cover; background-attachment: fixed; min-height: 100vh; display: flex; flex-direction: column; }
        
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 8%; background: #000; color: white; height: 70px; }
        .logo { font-size: 1.5rem; font-weight: 800; color: #ff4757; text-transform: uppercase; text-decoration: none; }
        .logo span { color: white; }

        .auth-container { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .auth-card { background: white; width: 100%; max-width: 420px; padding: 2.5rem; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.4); }
        
        h3 { color: #2f3542; margin-bottom: 1.5rem; text-align: center; font-size: 1.8rem; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #57606f; font-size: 0.9rem; }
        .form-group input { width: 100%; padding: 12px; border: 2px solid #f1f2f6; border-radius: 10px; transition: 0.3s; }
        .form-group input:focus { border-color: #ff4757; outline: none; }

        .btn-auth { width: 100%; padding: 14px; background: #ff4757; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; transition: 0.3s; }
        .btn-auth:hover { background: #ff6b81; transform: translateY(-2px); }

        .msg { background: #fff2f2; color: #ea2027; padding: 12px; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #ea2027; font-size: 0.9rem; }
        .switch-text { text-align: center; margin-top: 1.5rem; color: #57606f; }
        .switch-text a { color: #ff4757; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo">FEAST<span>FINDER</span></a>
        <nav class="nav-links">
            <a href="index.php" style="color: white; text-decoration: none; font-weight: 600;">Home</a>
        </nav>
    </header>

    <div class="auth-container">
        <div class="auth-card">
            <?php if($message != "") echo "<div class='msg'>$message</div>"; ?>

            <div id="login-form">
                <h3>Welcome Back</h3>
                <form action="Login.php" method="POST">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" name="login_btn" class="btn-auth">LOGIN</button>
                </form>
                <p class="switch-text">New to FeastFinder? <a href="javascript:void(0)" onclick="toggleAuth()">Create Account</a></p>
            </div>

            <div id="signup-form" style="display:none;">
                <h3>Join the Feast</h3>
                <form action="Login.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="full_name" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="address" placeholder="Delivery Address" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Phone Number" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" 
                               placeholder="Password (8+ chars, mix types)" 
                               pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" 
                               title="8+ chars, at least one letter, one number, and one symbol"
                               required>
                    </div>
                    <button type="submit" name="signup_btn" class="btn-auth">START FEASTING</button>
                </form>
                <p class="switch-text">Already a member? <a href="javascript:void(0)" onclick="toggleAuth()">Login instead</a></p>
            </div>
        </div>
    </div>

    <script>
        function toggleAuth() {
            const login = document.getElementById('login-form');
            const signup = document.getElementById('signup-form');
            if(login.style.display === "none") {
                login.style.display = "block";
                signup.style.display = "none";
            } else {
                login.style.display = "none";
                signup.style.display = "block";
            }
        }

        <?php if($show_welcome): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                alert("Welcome Admin, <?php echo $_SESSION['user_name']; ?>!");
                window.location.href = "admin/index.php";
            <?php else: ?>
                alert("Welcome back, <?php echo $_SESSION['user_name']; ?>!");
                window.location.href = "index.php";
            <?php endif; ?>
        <?php endif; ?>
    </script>
</body>
</html>
<?php ob_end_flush(); ?>