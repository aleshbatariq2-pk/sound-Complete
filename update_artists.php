<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
$artist = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM artists WHERE artist_id=$id"));

if(isset($_POST["update_artist"])){
    $name = clean($_POST["name"]);
    $bio = clean($_POST["bio"]);
    $country = clean($_POST["country"]);
    $birth_year = !empty($_POST["birth_year"]) ? $_POST["birth_year"] : "NULL";
    
    $query = "UPDATE artists SET name='$name', bio='$bio', country='$country', birth_year=$birth_year WHERE artist_id=$id";
    
    if(mysqli_query($connection, $query)){
        echo "<script>alert('Updated!'); window.location.href='read_artists.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Artist</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="header"><h1>✏️ Edit Artist</h1></div>
    <div class="nav"><a href="read_artists.php">← Back</a></div>
    <div class="container">
        <div class="form-box">
            <form method="post">
                <div class="form-group">
                    <label>Name:*</label>
                    <input type="text" name="name" value="<?php echo $artist['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Bio:</label>
                    <textarea name="bio" rows="4"><?php echo $artist['bio']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Country:</label>
                    <input type="text" name="country" value="<?php echo $artist['country']; ?>">
                </div>
                <div class="form-group">
                    <label>Birth Year:</label>
                    <input type="number" name="birth_year" value="<?php echo $artist['birth_year']; ?>">
                </div>
                <button type="submit" name="update_artist" class="btn">Update</button>
            </form>
        </div>
    </div>
</body>
</html>
