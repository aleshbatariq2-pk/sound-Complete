<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
$artist = mysqli_fetch_assoc(mysqli_query($connection, "SELECT profile_image FROM artists WHERE artist_id=$id"));
if($artist["profile_image"] && file_exists($artist["profile_image"])){ unlink($artist["profile_image"]); }
if(mysqli_query($connection, "DELETE FROM artists WHERE artist_id=$id")){
    echo "<script>alert('Deleted!'); window.location.href='read_artists.php'</script>";
}else{
    echo "<script>alert('Error!'); window.location.href='read_artists.php'</script>";
}
?>
