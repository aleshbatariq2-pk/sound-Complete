<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head><title>Add Artist</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="header"><h1>🎤 Add New Artist</h1></div>
    <div class="nav">
        <a href="admin_dashboard.php">← Dashboard</a>
        <a href="read_artists.php">View Artists</a>
    </div>
    <div class="container">
        <div class="form-box">
            <form action="create_artists.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Artist Name:*</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Bio:</label>
                    <textarea name="bio" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Country:</label>
                    <input type="text" name="country">
                </div>
                <div class="form-group">
                    <label>Birth Year:</label>
                    <input type="number" name="birth_year" min="1900" max="2020">
                </div>
                <div class="form-group">
                    <label>Profile Image:</label>
                    <input type="file" name="profile_image" accept="image/*">
                </div>
                <button type="submit" name="add_artist" class="btn">Add Artist</button>
            </form>
        </div>
    </div>
</body>
</html>
