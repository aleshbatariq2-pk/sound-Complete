<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
$video = mysqli_fetch_assoc(mysqli_query($connection, "SELECT file_path, thumbnail FROM videos WHERE video_id=$id"));
if($video["file_path"] && file_exists($video["file_path"])){ unlink($video["file_path"]); }
if($video["thumbnail"] && file_exists($video["thumbnail"])){ unlink($video["thumbnail"]); }
if(mysqli_query($connection, "DELETE FROM videos WHERE video_id=$id")){
    echo "<script>alert('Deleted!'); window.location.href='read_videos.php'</script>";
}
?>