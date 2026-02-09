<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ header("location:login.php"); exit; }
include("dbconnection.php");

if(isset($_POST["add_artist"])){
    $name = clean($_POST["name"]);
    $bio = clean($_POST["bio"]);
    $country = clean($_POST["country"]);
    $birth_year = !empty($_POST["birth_year"]) ? $_POST["birth_year"] : "NULL";
    
    $image_path = "NULL";
    if(!empty($_FILES["profile_image"]["name"])){
        $file = $_FILES["profile_image"];
        $filename = time() . "_" . basename($file["name"]);
        $path = UPLOAD_IMAGE_PATH . $filename;
        move_uploaded_file($file["tmp_name"], $path);
        $image_path = "'" . $path . "'";
    }
    
    $query = "INSERT INTO artists (name, bio, profile_image, country, birth_year) VALUES ('$name', '$bio', $image_path, '$country', $birth_year)";
    
    if(mysqli_query($connection, $query)){
        echo "<script>alert('Artist Added!'); window.location.href='read_artists.php'</script>";
    }else{
        echo "<script>alert('Error!'); window.location.href='form_artists.php'</script>";
    }
}
?>
