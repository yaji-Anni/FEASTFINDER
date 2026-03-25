<?php 
ob_start();
session_start();
include 'config.php'; // Ensure this file defines $conn

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = mysqli_real_escape_string($conn, $_POST['firstname'] . " " . $_POST['lastname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // 1. Check if passwords match
    if ($password !== $confirm) {
        $message = "<p style='color:red;'>Passwords do not match!</p>";
    } 
    // 2. PHP Validation for 8 chars, 1 Letter, 1 Number, 1 Special Char
    elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/', $password)) {
        $message = "<p style='color:red;'>Password must be 8+ chars with letters, numbers, and symbols.</p>";
    }
    else {
        $hashed_password = $password;
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')"; 
        
        if (mysqli_query($conn, $sql)) {
            $message = "<p style='color:green;'>Registered successfully! <a href='login.php'>Login here</a></p>";
        } else {
            $message = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | FeastFinder</title>
    <link rel="stylesheet" href="reg.css">
    <style>
        /* Basic styling to keep it clean */
        .reg-box { width: 350px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .btn-reg { background: #ff4757; color: white; border: none; padding: 12px; width: 95%; cursor: pointer; font-weight: bold; border-radius: 5px; }
    </style>
</head>
<body>
   
    <div class="reg-box">
        <img src="pinbg2.jpg" alt="" style="width: 100px;">
        <h3>REGISTRATION</h3>
        
        <?php echo $message; ?>

        <form action="register.php" method="post">
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            
            <input type="password" name="password" 
                   placeholder="Password (8+ chars, mix letters/numbers/symbols)" 
                   pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$"
                   title="Must contain at least 8 characters, one letter, one number and one special character"
                   required>
            
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            
            <button type="submit" class="btn-reg">REGISTER NOW</button>
        </form>
        
        <p style="margin-top:15px;">Already have an account? <a href="login.php">Login</a></p>
    </div>
   
</body>
</html>