<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");
$result = mysqli_query($connection, "SELECT * FROM video_full_details ORDER BY upload_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Videos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header"><h1>🎬 All Videos</h1></div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <?php if($_SESSION["role"]=="Administrator"):?><a href="form_videos.php">➕ Add</a><?php endif;?>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="container">
        <table>
            <thead><tr><th>ID</th><th>Title</th><th>Artist</th><th>Genre</th><th>Rating</th><th>Views</th><th>Likes</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while($v=mysqli_fetch_assoc($result)):?>
                <tr>
                    <td><?php echo $v["video_id"];?></td>
                    <td>
                        <a href="video_detail.php?id=<?php echo $v['video_id'];?>" style="color:#667eea;text-decoration:none;font-weight:bold;">
                            📹 <?php echo $v["title"];?>
                            <?php if($v["is_new"]):?><span class="new-badge">NEW</span><?php endif;?>
                            <?php if($v["is_featured"]):?><span class="featured-badge">★</span><?php endif;?>
                        </a>
                    </td>
                    <td><a href="artist_detail.php?id=<?php echo $v['artist_id'];?>" style="color:#667eea;text-decoration:none;"><?php echo $v["artist_name"];?></a></td>
                    <td><?php echo $v["genre_name"]??"-";?></td>
                    <td><?php echo $v["avg_rating"]>0?"⭐ ".number_format($v["avg_rating"],1):"-";?></td>
                    <td><?php echo number_format($v["view_count"]);?></td>
                    <td>❤️ <?php echo number_format($v["total_likes"]);?></td>
                    <td class="actions">
                        <a href="video_detail.php?id=<?php echo $v['video_id'];?>" class="btn btn-success">▶ Watch</a>
                        <?php if($_SESSION["role"]=="Administrator"):?>
                        <a href="update_videos.php?id=<?php echo $v['video_id'];?>" class="btn btn-warning">Edit</a>
                        <a href="delete_videos.php?id=<?php echo $v['video_id'];?>" class="btn btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        <?php endif;?>
                    </td>
                </tr>
                <?php endwhile;?>
            </tbody>
        </table>
    </div>
</body>
</html>