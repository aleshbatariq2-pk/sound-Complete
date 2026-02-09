<?php
session_start();
if(!isset($_SESSION["logged_in"])){ die(json_encode(['success'=>false])); }
include("dbconnection.php");
$type = $_GET["type"];
$id = $_GET["id"];
$user_id = $_SESSION["user_id"];
if($type == "music"){
    mysqli_query($connection, "CALL toggle_music_like($id, $user_id)");
}else{
    mysqli_query($connection, "CALL toggle_video_like($id, $user_id)");
}
echo json_encode(['success'=>true]);
?>