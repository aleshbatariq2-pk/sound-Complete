<?php
include("config.php");
$connection = mysqli_connect($host, $dbusername, $dbpassword, $databasename);
if(!$connection){
    die("Connection Failed!");
}

// dbconnection.php
$host = "localhost";
$username = "root";
$password = "";
$database = "sound_db"; // Apna database naam daalein

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Clean function
function clean($data) {
    global $connection;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($connection, $data);
    return $data;
}

?>
