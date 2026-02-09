<?php
session_start();
include("dbconnection.php");
$email = clean($_POST["email"]);
$password = $_POST["password"];
$query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($connection, $query);
if(mysqli_num_rows($result) > 0){
    $user = mysqli_fetch_assoc($result);
    if($user["status"] == "Blocked"){
        echo "<script>alert('Account Blocked!'); window.location.href='login.php'</script>";
        exit;
    }
    if(password_verify($password, $user["password"])){
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["logged_in"] = true;
        mysqli_query($connection, "UPDATE users SET last_login=NOW(), login_count=login_count+1 WHERE user_id=".$user["user_id"]);
        if($user["role"] == "Administrator"){
            header("location:admin_dashboard.php");
        }else{
            header("location:index.php");
        }
    }else{
        echo "<script>alert('Wrong Password!'); window.location.href='login.php'</script>";
    }
}else{
    echo "<script>alert('User Not Found!'); window.location.href='signup.php'</script>";
}
?>
