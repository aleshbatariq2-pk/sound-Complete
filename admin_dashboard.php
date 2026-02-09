<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){
    header("location:login.php"); exit;
}
include("dbconnection.php");
$music_count = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM music"))["c"];
$video_count = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM videos"))["c"];
$user_count = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM users"))["c"];
$artist_count = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM artists"))["c"];
$album_count = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM albums"))["c"];
$genre_count = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as c FROM genres"))["c"];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>👑 Admin Dashboard</h1>
        <p>Welcome, <?php echo $_SESSION["name"]; ?>!</p>
    </div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="read_music.php">🎵 Music</a>
        <a href="read_videos.php">🎬 Videos</a>
        <a href="read_artists.php">🎤 Artists</a>
        <a href="read_albums.php">💿 Albums</a>
        <a href="read_genres.php">🎭 Genres</a>
        <a href="read_languages.php">🌐 Languages</a>
        <a href="read_users.php">👥 Users</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="container">
        <h2>📊 Statistics</h2>
        <div class="grid">
            <div class="stat-box">
                <div class="number"><?php echo $music_count; ?></div>
                <div class="label">Total Music</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $video_count; ?></div>
                <div class="label">Total Videos</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $user_count; ?></div>
                <div class="label">Total Users</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $artist_count; ?></div>
                <div class="label">Total Artists</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $album_count; ?></div>
                <div class="label">Total Albums</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $genre_count; ?></div>
                <div class="label">Total Genres</div>
            </div>
        </div>
        <h2 style="margin-top:40px">⚡ Quick Actions</h2>
        <div class="grid">
            <a href="form_music.php" class="card" style="text-decoration:none">
                <h3>➕ Add Music</h3>
                <p>Upload new music tracks</p>
            </a>
            <a href="form_videos.php" class="card" style="text-decoration:none">
                <h3>➕ Add Video</h3>
                <p>Upload new videos</p>
            </a>
            <a href="form_artists.php" class="card" style="text-decoration:none">
                <h3>➕ Add Artist</h3>
                <p>Create artist profile</p>
            </a>
            <a href="form_albums.php" class="card" style="text-decoration:none">
                <h3>➕ Add Album</h3>
                <p>Create new album</p>
            </a>
            <a href="form_genres.php" class="card" style="text-decoration:none">
                <h3>➕ Add Genre</h3>
                <p>Add music genre</p>
            </a>
            <a href="form_languages.php" class="card" style="text-decoration:none">
                <h3>➕ Add Language</h3>
                <p>Add language option</p>
            </a>
        </div>
    </div>
</body>
</html>
