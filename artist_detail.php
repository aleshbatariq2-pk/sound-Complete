<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
$artist = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM artist_stats WHERE artist_id=$id"));
$music = mysqli_query($connection, "SELECT * FROM music_full_details WHERE artist_id=$id ORDER BY upload_date DESC");
$videos = mysqli_query($connection, "SELECT * FROM video_full_details WHERE artist_id=$id ORDER BY upload_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $artist["name"]; ?> - SOUND Group</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>🎤 <?php echo $artist["name"]; ?></h1>
        <p><?php echo $artist["country"]; ?> <?php echo $artist["birth_year"]?"| Born: ".$artist["birth_year"]:""; ?></p>
    </div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="read_artists.php">🎤 All Artists</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="container">
        <div class="stats">
            <div class="stat-box">
                <div class="number"><?php echo $artist["total_music"]; ?></div>
                <div class="label">Music Tracks</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $artist["total_videos"]; ?></div>
                <div class="label">Videos</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($artist["total_plays"]); ?></div>
                <div class="label">Total Plays</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($artist["total_views"]); ?></div>
                <div class="label">Total Views</div>
            </div>
        </div>
        <?php if($artist["bio"]): ?>
        <div class="section">
            <h2>📖 Biography</h2>
            <p><?php echo nl2br($artist["bio"]); ?></p>
        </div>
        <?php endif; ?>
        <div class="section">
            <h2>🎵 Music by <?php echo $artist["name"]; ?></h2>
            <div class="grid">
                <?php while($m = mysqli_fetch_assoc($music)): ?>
                <a href="music_detail.php?id=<?php echo $m['music_id']; ?>" class="card" style="text-decoration:none;">
                    <h3><?php echo $m["title"]; ?></h3>
                    <p><?php echo $m["album_name"]??"Single"; ?> | <?php echo $m["release_year"]; ?></p>
                    <p>▶ <?php echo number_format($m["play_count"]); ?> plays</p>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
        <div class="section">
            <h2>🎬 Videos by <?php echo $artist["name"]; ?></h2>
            <div class="grid">
                <?php while($v = mysqli_fetch_assoc($videos)): ?>
                <a href="video_detail.php?id=<?php echo $v['video_id']; ?>" class="card" style="text-decoration:none;">
                    <h3><?php echo $v["title"]; ?></h3>
                    <p><?php echo $v["release_year"]; ?></p>
                    <p>👁 <?php echo number_format($v["view_count"]); ?> views</p>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>