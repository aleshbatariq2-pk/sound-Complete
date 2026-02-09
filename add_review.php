<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");
$review_text = clean($_POST["review_text"]);
$user_id = $_SESSION["user_id"];
if(isset($_POST["add_music_review"])){
    $music_id = $_POST["music_id"];
    mysqli_query($connection, "INSERT INTO music_reviews (music_id, user_id, review_text) VALUES ($music_id, $user_id, '$review_text')");
    echo "<script>alert('Review Posted!'); window.location.href='music_detail.php?id=$music_id'</script>";
}else{
    $video_id = $_POST["video_id"];
    mysqli_query($connection, "INSERT INTO video_reviews (video_id, user_id, review_text) VALUES ($video_id, $user_id, '$review_text')");
    echo "<script>alert('Review Posted!'); window.location.href='video_detail.php?id=$video_id'</script>";
}
?>