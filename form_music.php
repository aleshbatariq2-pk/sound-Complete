<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$artists = mysqli_query($connection, "SELECT * FROM artists ORDER BY name");
$albums = mysqli_query($connection, "SELECT * FROM albums ORDER BY title");
$genres = mysqli_query($connection, "SELECT * FROM genres ORDER BY name");
$languages = mysqli_query($connection, "SELECT * FROM languages ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Music</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header"><h1>🎵 Add New Music</h1></div>
    <div class="nav">
        <a href="admin_dashboard.php">← Back to Dashboard</a>
        <a href="read_music.php">View All Music</a>
    </div>
    <div class="container">
        <div class="form-box">
            <form action="create_music.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Title:*</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Artist:*</label>
                    <select name="artist_id" required>
                        <option value="">Select Artist</option>
                        <?php while($a = mysqli_fetch_assoc($artists)): ?>
                        <option value="<?php echo $a['artist_id']; ?>"><?php echo $a['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Album:</label>
                    <select name="album_id">
                        <option value="">None/Single</option>
                        <?php while($al = mysqli_fetch_assoc($albums)): ?>
                        <option value="<?php echo $al['album_id']; ?>"><?php echo $al['title']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Genre:</label>
                    <select name="genre_id">
                        <option value="">Select Genre</option>
                        <?php while($g = mysqli_fetch_assoc($genres)): ?>
                        <option value="<?php echo $g['genre_id']; ?>"><?php echo $g['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Language:</label>
                    <select name="language_id">
                        <option value="">Select Language</option>
                        <?php while($l = mysqli_fetch_assoc($languages)): ?>
                        <option value="<?php echo $l['language_id']; ?>"><?php echo $l['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Release Year:</label>
                    <input type="number" name="release_year" min="1900" max="2030" value="<?php echo date('Y'); ?>">
                </div>
                <div class="form-group">
                    <label>Duration (e.g. 3:45):</label>
                    <input type="text" name="duration" placeholder="3:45">
                </div>
                <div class="form-group">
                    <label>Music File:*</label>
                    <input type="file" name="music_file" accept=".mp3,.wav,.ogg,.m4a" required>
                </div>
                <div class="form-group">
                    <label>Cover Image:</label>
                    <input type="file" name="cover_image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                <button type="submit" name="add_music" class="btn">Add Music</button>
            </form>
        </div>
    </div>
</body>
</html>
