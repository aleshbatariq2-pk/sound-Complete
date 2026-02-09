<?php session_start(); if(isset($_SESSION["logged_in"])){ header("location:index.php"); exit; } ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - SOUND Group</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="logo"><h1>🎵 Create Account</h1></div>
        <form action="signup_process.php" method="post">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Phone:</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-group">
                <label>Address:</label>
                <textarea name="address" required rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password:</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn" style="width:100%">Sign Up</button>
        </form>
        <div class="links">Have account? <a href="login.php">Login</a></div>
    </div>
</body>
</html>
