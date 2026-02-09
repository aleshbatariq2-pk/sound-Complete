<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
$music = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM music WHERE music_id=$id"));
$artists = mysqli_query($connection, "SELECT * FROM artists ORDER BY name");
$albums = mysqli_query($connection, "SELECT * FROM albums ORDER BY title");
$genres = mysqli_query($connection, "SELECT * FROM genres ORDER BY name");
$languages = mysqli_query($connection, "SELECT * FROM languages ORDER BY name");

if(isset($_POST["update_music"])){
    $title = clean($_POST["title"]);
    $artist_id = $_POST["artist_id"];
    $album_id = !empty($_POST["album_id"]) ? $_POST["album_id"] : "NULL";
    $genre_id = !empty($_POST["genre_id"]) ? $_POST["genre_id"] : "NULL";
    $language_id = !empty($_POST["language_id"]) ? $_POST["language_id"] : "NULL";
    $year = $_POST["release_year"];
    $duration = clean($_POST["duration"]);
    $description = clean($_POST["description"]);
    $is_featured = isset($_POST["is_featured"]) ? 1 : 0;
    
    $query = "UPDATE music SET title='$title', artist_id=$artist_id, album_id=$album_id, genre_id=$genre_id, language_id=$language_id, release_year='$year', duration='$duration', description='$description', is_featured=$is_featured WHERE music_id=$id";
    
    if(mysqli_query($connection, $query)){
        echo "<script>alert('Updated!'); window.location.href='read_music.php'</script>";
    }else{
        echo "<script>alert('Error!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Music</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header"><h1>✏️ Edit Music</h1></div>
    <div class="nav">
        <a href="read_music.php">← Back to Music</a>
    </div>
    <div class="container">
        <div class="form-box">
            <form method="post">
                <div class="form-group">
                    <label>Title:*</label>
                    <input type="text" name="title" value="<?php echo $music['title']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Artist:*</label>
                    <select name="artist_id" required>
                        <?php while($a = mysqli_fetch_assoc($artists)): ?>
                        <option value="<?php echo $a['artist_id']; ?>" <?php echo $a['artist_id']==$music['artist_id']?'selected':''; ?>><?php echo $a['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Album:</label>
                    <select name="album_id">
                        <option value="">None</option>
                        <?php while($al = mysqli_fetch_assoc($albums)): ?>
                        <option value="<?php echo $al['album_id']; ?>" <?php echo $al['album_id']==$music['album_id']?'selected':''; ?>><?php echo $al['title']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Genre:</label>
                    <select name="genre_id">
                        <option value="">None</option>
                        <?php while($g = mysqli_fetch_assoc($genres)): ?>
                        <option value="<?php echo $g['genre_id']; ?>" <?php echo $g['genre_id']==$music['genre_id']?'selected':''; ?>><?php echo $g['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Language:</label>
                    <select name="language_id">
                        <option value="">None</option>
                        <?php while($l = mysqli_fetch_assoc($languages)): ?>
                        <option value="<?php echo $l['language_id']; ?>" <?php echo $l['language_id']==$music['language_id']?'selected':''; ?>><?php echo $l['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Year:</label>
                    <input type="number" name="release_year" value="<?php echo $music['release_year']; ?>">
                </div>
                <div class="form-group">
                    <label>Duration:</label>
                    <input type="text" name="duration" value="<?php echo $music['duration']; ?>">
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" rows="4"><?php echo $music['description']; ?></textarea>
                </div>
                <div class="form-group">
                    <label><input type="checkbox" name="is_featured" <?php echo $music['is_featured']?'checked':''; ?>> Featured</label>
                </div>
                <button type="submit" name="update_music" class="btn">Update Music</button>
            </form>
        </div>
    </div>
</body>
</html>
