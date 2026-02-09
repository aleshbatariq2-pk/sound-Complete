<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");
$site = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM site_info LIMIT 1"));
$music_query = "CALL get_latest_music(8)";
$music_result = mysqli_query($connection, $music_query);
$latest_music = [];
while($row = mysqli_fetch_assoc($music_result)){ $latest_music[] = $row; }
mysqli_free_result($music_result);
mysqli_next_result($connection);
$video_query = "CALL get_latest_videos(8)";
$video_result = mysqli_query($connection, $video_query);
$latest_videos = [];
while($row = mysqli_fetch_assoc($video_result)){ $latest_videos[] = $row; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - SOUND Group</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hero {
            background: linear-gradient(135deg, rgba(102,126,234,0.9), rgba(118,75,162,0.9));
            color: white;
            padding: 60px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 40px;
        }
        .hero h2 { font-size: 48px; margin-bottom: 15px; }
        .hero p { font-size: 20px; }
        .clickable-card {
            cursor: pointer;
            transition: all 0.3s;
        }
        .clickable-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .play-btn {
            background: rgba(102,126,234,0.9);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎵 <?php echo $site["site_name"]; ?></h1>
        <p>Welcome, <?php echo $_SESSION["name"]; ?>!</p>
    </div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="read_music.php">🎵 Music</a>
        <a href="read_videos.php">🎬 Videos</a>
        <a href="read_artists.php">🎤 Artists</a>
        <a href="read_albums.php">💿 Albums</a>
        <a href="search_music.php">🔍 Search</a>
        <?php if($_SESSION["role"] == "Administrator"): ?>
            <a href="admin_dashboard.php">👑 Admin</a>
        <?php endif; ?>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="container">
        <div class="hero">
            <h2><?php echo $site["site_name"]; ?></h2>
            <p><?php echo $site["description"]; ?></p>
        </div>
        
        <h2 style="font-size:32px;margin-bottom:25px;">🎵 Latest Music <span style="font-size:16px;color:#666;">(Click to play)</span></h2>
        <div class="grid">
            <?php foreach($latest_music as $m): ?>
            <div class="card clickable-card" onclick="window.location.href='music_detail.php?id=<?php echo $m['music_id']; ?>'">
                <h3>
                    <?php echo $m["title"]; ?>
                    <?php if($m["is_new"]): ?><span class="new-badge">NEW</span><?php endif; ?>
                    <?php if($m["is_featured"]): ?><span class="featured-badge">★</span><?php endif; ?>
                </h3>
                <p><strong>Artist:</strong> <?php echo $m["artist_name"]; ?></p>
                <p><strong>Album:</strong> <?php echo $m["album_name"]??"Single"; ?></p>
                <p><strong>Genre:</strong> <?php echo $m["genre_name"]; ?></p>
                <?php if($m["avg_rating"] > 0): ?>
                <p>⭐ <?php echo number_format($m["avg_rating"], 1); ?>/5 (<?php echo $m["rating_count"]; ?>)</p>
                <?php endif; ?>
                <p>▶ <?php echo number_format($m["play_count"]); ?> plays | ❤️ <?php echo number_format($m["total_likes"]); ?></p>
                <div class="play-btn">🎧 Play Now</div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <h2 style="font-size:32px;margin:50px 0 25px 0;">🎬 Latest Videos <span style="font-size:16px;color:#666;">(Click to watch)</span></h2>
        <div class="grid">
            <?php foreach($latest_videos as $v): ?>
            <div class="card clickable-card" onclick="window.location.href='video_detail.php?id=<?php echo $v['video_id']; ?>'">
                <h3>
                    <?php echo $v["title"]; ?>
                    <?php if($v["is_new"]): ?><span class="new-badge">NEW</span><?php endif; ?>
                    <?php if($v["is_featured"]): ?><span class="featured-badge">★</span><?php endif; ?>
                </h3>
                <p><strong>Artist:</strong> <?php echo $v["artist_name"]; ?></p>
                <p><strong>Genre:</strong> <?php echo $v["genre_name"]; ?></p>
                <p><strong>Year:</strong> <?php echo $v["release_year"]; ?></p>
                <?php if($v["avg_rating"] > 0): ?>
                <p>⭐ <?php echo number_format($v["avg_rating"], 1); ?>/5 (<?php echo $v["rating_count"]; ?>)</p>
                <?php endif; ?>
                <p>👁 <?php echo number_format($v["view_count"]); ?> views | ❤️ <?php echo number_format($v["total_likes"]); ?></p>
                <div class="play-btn">▶️ Watch Now</div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
