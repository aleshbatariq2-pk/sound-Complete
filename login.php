<?php
session_start();
if(isset($_SESSION["logged_in"])){ header("location:index.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - SOUND Group</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="logo"><h1>🎵 SOUND Group</h1><p>Entertainment Portal</p></div>
        <form action="login_process.php" method="post">
            <div class="form-group">
                <label>📧 Email:</label>
                <input type="email" name="email" required placeholder="your@email.com">
            </div>
            <div class="form-group">
                <label>🔒 Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="loginbtn" class="btn" style="width:100%">Login</button>
        </form>
        <div class="links">Don't have account? <a href="signup.php">Sign Up</a></div>
    </div>
</body>
</html>
