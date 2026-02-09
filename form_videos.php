<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$artists = mysqli_query($connection, "SELECT * FROM artists ORDER BY name");
$genres = mysqli_query($connection, "SELECT * FROM genres ORDER BY name");
$languages = mysqli_query($connection, "SELECT * FROM languages ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head><title>Add Video</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="header"><h1>🎬 Add New Video</h1></div>
    <div class="nav"><a href="admin_dashboard.php">← Dashboard</a><a href="read_videos.php">View Videos</a></div>
    <div class="container">
        <div class="form-box">
            <form action="create_videos.php" method="post" enctype="multipart/form-data">
                <div class="form-group"><label>Title:*</label><input type="text" name="title" required></div>
                <div class="form-group"><label>Artist:*</label><select name="artist_id" required><option value="">Select</option><?php while($a = mysqli_fetch_assoc($artists)): ?><option value="<?php echo $a['artist_id']; ?>"><?php echo $a['name']; ?></option><?php endwhile; ?></select></div>
                <div class="form-group"><label>Genre:</label><select name="genre_id"><option value="">Select</option><?php while($g = mysqli_fetch_assoc($genres)): ?><option value="<?php echo $g['genre_id']; ?>"><?php echo $g['name']; ?></option><?php endwhile; ?></select></div>
                <div class="form-group"><label>Language:</label><select name="language_id"><option value="">Select</option><?php while($l = mysqli_fetch_assoc($languages)): ?><option value="<?php echo $l['language_id']; ?>"><?php echo $l['name']; ?></option><?php endwhile; ?></select></div>
                <div class="form-group"><label>Year:</label><input type="number" name="release_year" value="<?php echo date('Y'); ?>"></div>
                <div class="form-group"><label>Duration:</label><input type="text" name="duration" placeholder="5:30"></div>
                <div class="form-group"><label>Video File:*</label><input type="file" name="video_file" accept=".mp4,.avi,.mov,.mkv" required></div>
                <div class="form-group"><label>Thumbnail:</label><input type="file" name="thumbnail" accept="image/*"></div>
                <div class="form-group"><label>Description:</label><textarea name="description" rows="4"></textarea></div>
                <button type="submit" name="add_video" class="btn">Add Video</button>
            </form>
        </div>
    </div>
</body>
</html>