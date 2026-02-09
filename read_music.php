<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");
$result = mysqli_query($connection, "SELECT * FROM music_full_details ORDER BY upload_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Music</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header"><h1>🎵 All Music</h1></div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <?php if($_SESSION["role"]=="Administrator"):?><a href="form_music.php">➕ Add</a><?php endif;?>
        <a href="search_music.php">🔍 Search</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="container">
        <table>
            <thead><tr><th>ID</th><th>Title</th><th>Artist</th><th>Album</th><th>Genre</th><th>Rating</th><th>Plays</th><th>Likes</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while($m=mysqli_fetch_assoc($result)):?>
                <tr>
                    <td><?php echo $m["music_id"];?></td>
                    <td>
                        <a href="music_detail.php?id=<?php echo $m['music_id'];?>" style="color:#667eea;text-decoration:none;font-weight:bold;">
                            🎧 <?php echo $m["title"];?>
                            <?php if($m["is_new"]):?><span class="new-badge">NEW</span><?php endif;?>
                            <?php if($m["is_featured"]):?><span class="featured-badge">★</span><?php endif;?>
                        </a>
                    </td>
                    <td><a href="artist_detail.php?id=<?php echo $m['artist_id'];?>" style="color:#667eea;text-decoration:none;"><?php echo $m["artist_name"];?></a></td>
                    <td><?php echo $m["album_name"]??"-";?></td>
                    <td><?php echo $m["genre_name"]??"-";?></td>
                    <td><?php echo $m["avg_rating"]>0?"⭐ ".number_format($m["avg_rating"],1):"-";?></td>
                    <td><?php echo number_format($m["play_count"]);?></td>
                    <td>❤️ <?php echo number_format($m["total_likes"]);?></td>
                    <td class="actions">
                        <a href="music_detail.php?id=<?php echo $m['music_id'];?>" class="btn btn-success">▶ Play</a>
                        <?php if($_SESSION["role"]=="Administrator"):?>
                        <a href="update_music.php?id=<?php echo $m['music_id'];?>" class="btn btn-warning">Edit</a>
                        <a href="delete_music.php?id=<?php echo $m['music_id'];?>" class="btn btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        <?php endif;?>
                    </td>
                </tr>
                <?php endwhile;?>
            </tbody>
        </table>
    </div>
</body>
</html>