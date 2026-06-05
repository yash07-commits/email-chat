<?php
include 'config.php';

if(isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' OR email = '$email'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Username or email already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, email, password, full_name) 
                      VALUES ('$username', '$email', '$hashed_password', '$full_name')";
            if(mysqli_query($conn, $query)) {
                // ✅ Register thaya pachi auto login karavo
                $user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['full_name'] = $full_name;
                
                // ✅ Direct chat page par redirect
                header("Location: index.php");
                exit;
            } else {
                $error = "Registration failed!";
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
    <title>Register - Chat System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:Arial;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:flex;justify-content:center;align-items:center;padding:20px;}
        .register-box{background:white;border-radius:20px;padding:40px;width:100%;max-width:450px;box-shadow:0 20px 60px rgba(0,0,0,0.3);}
        .register-box h2{text-align:center;margin-bottom:30px;color:#333;}
        .input-group{margin-bottom:20px;}
        .input-group label{display:block;margin-bottom:8px;color:#666;font-weight:500;}
        .input-group input{width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;font-size:1em;}
        .input-group input:focus{outline:none;border-color:#667eea;}
        button{width:100%;padding:12px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;border:none;border-radius:10px;cursor:pointer;font-size:1em;}
        button:hover{transform:translateY(-2px);}
        .error{background:#ff4444;color:white;padding:10px;border-radius:10px;margin-bottom:20px;text-align:center;}
        .success{background:#00C851;color:white;padding:10px;border-radius:10px;margin-bottom:20px;text-align:center;}
        .link{text-align:center;margin-top:20px;}
        .link a{color:#667eea;text-decoration:none;}
    </style>
</head>
<body>
    <div class="register-box">
        <h2><i class="fas fa-user-plus"></i> Register</h2>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="input-group">
                <label><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="full_name" required placeholder="Enter your full name">
            </div>
            <div class="input-group">
                <label><i class="fas fa-user-tag"></i> Username</label>
                <input type="text" name="username" required placeholder="Choose a username">
            </div>
            <div class="input-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="input-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" required placeholder="Choose a password">
            </div>
            <div class="input-group">
                <label><i class="fas fa-lock"></i> Confirm Password</label>
                <input type="password" name="confirm_password" required placeholder="Confirm password">
            </div>
            <button type="submit"><i class="fas fa-user-plus"></i> Register</button>
        </form>
        <div class="link">Already have an account? <a href="login.php">Login here</a></div>
    </div>
</body>
</html>