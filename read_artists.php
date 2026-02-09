<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");
$result = mysqli_query($connection, "SELECT * FROM artist_stats ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head><title>Artists</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="header"><h1>🎤 All Artists</h1></div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <?php if($_SESSION["role"]=="Administrator"):?><a href="form_artists.php">➕ Add</a><?php endif;?>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="container">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Country</th><th>Music</th><th>Videos</th><th>Total Plays</th><th>Total Views</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while($a=mysqli_fetch_assoc($result)):?>
                <tr>
                    <td><?php echo $a["artist_id"];?></td>
                    <td>
                        <a href="artist_detail.php?id=<?php echo $a['artist_id'];?>" style="color:#667eea;text-decoration:none;font-weight:bold;">
                            🎤 <?php echo $a["name"];?>
                        </a>
                    </td>
                    <td><?php echo $a["country"]??"-";?></td>
                    <td><?php echo $a["total_music"];?></td>
                    <td><?php echo $a["total_videos"];?></td>
                    <td><?php echo number_format($a["total_plays"]);?></td>
                    <td><?php echo number_format($a["total_views"]);?></td>
                    <td class="actions">
                        <a href="artist_detail.php?id=<?php echo $a['artist_id'];?>" class="btn btn-success">View Profile</a>
                        <?php if($_SESSION["role"]=="Administrator"):?>
                        <a href="update_artists.php?id=<?php echo $a['artist_id'];?>" class="btn btn-warning">Edit</a>
                        <a href="delete_artists.php?id=<?php echo $a['artist_id'];?>" class="btn btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        <?php endif;?>
                    </td>
                </tr>
                <?php endwhile;?>
            </tbody>
        </table>
    </div>
</body>
</html>