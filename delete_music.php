<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
$music = mysqli_fetch_assoc(mysqli_query($connection, "SELECT file_path, cover_image FROM music WHERE music_id=$id"));
if($music["file_path"] && file_exists($music["file_path"])){ unlink($music["file_path"]); }
if($music["cover_image"] && file_exists($music["cover_image"])){ unlink($music["cover_image"]); }
if(mysqli_query($connection, "DELETE FROM music WHERE music_id=$id")){
    echo "<script>alert('Deleted!'); window.location.href='read_music.php'</script>";
}else{
    echo "<script>alert('Error!'); window.location.href='read_music.php'</script>";
}
?>
