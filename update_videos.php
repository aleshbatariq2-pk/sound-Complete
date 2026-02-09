<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
$video = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM videos WHERE video_id=$id"));
if(isset($_POST["update_video"])){
    $title = clean($_POST["title"]);
    $description = clean($_POST["description"]);
    $is_featured = isset($_POST["is_featured"]) ? 1 : 0;
    if(mysqli_query($connection, "UPDATE videos SET title='$title', description='$description', is_featured=$is_featured WHERE video_id=$id")){
        echo "<script>alert('Updated!'); window.location.href='read_videos.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Video</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="header"><h1>✏️ Edit Video</h1></div>
    <div class="nav"><a href="read_videos.php">← Back</a></div>
    <div class="container">
        <div class="form-box">
            <form method="post">
                <div class="form-group"><label>Title:*</label><input type="text" name="title" value="<?php echo $video['title']; ?>" required></div>
                <div class="form-group"><label>Description:</label><textarea name="description" rows="4"><?php echo $video['description']; ?></textarea></div>
                <div class="form-group"><label><input type="checkbox" name="is_featured" <?php echo $video['is_featured']?'checked':''; ?>> Featured</label></div>
                <button type="submit" name="update_video" class="btn">Update</button>
            </form>
        </div>
    </div>
</body>
</html>