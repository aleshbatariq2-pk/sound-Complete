<?php
session_start();
if(!isset($_SESSION["logged_in"])){ die(json_encode(['success'=>false])); }
include("dbconnection.php");
$type = $_GET["type"];
$id = $_GET["id"];
$rating = $_GET["rating"];
$user_id = $_SESSION["user_id"];
if($type == "music"){
    $table = "music_ratings";
    $col = "music_id";
}else{
    $table = "video_ratings";
    $col = "video_id";
}
$check = mysqli_query($connection, "SELECT * FROM $table WHERE $col=$id AND user_id=$user_id");
if(mysqli_num_rows($check) > 0){
    mysqli_query($connection, "UPDATE $table SET rating=$rating WHERE $col=$id AND user_id=$user_id");
}else{
    mysqli_query($connection, "INSERT INTO $table ($col, user_id, rating) VALUES ($id, $user_id, $rating)");
}
echo json_encode(['success'=>true]);
?>