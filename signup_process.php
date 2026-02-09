<?php
include("dbconnection.php");
$username = clean($_POST["username"]);
$name = clean($_POST["name"]);
$email = clean($_POST["email"]);
$phone = clean($_POST["phone"]);
$address = clean($_POST["address"]);
$password = $_POST["password"];
$confirm = $_POST["confirm_password"];
if($password != $confirm){
    echo "<script>alert('Passwords do not match!'); window.location.href='signup.php'</script>";
    exit;
}
$check = mysqli_query($connection, "SELECT * FROM users WHERE username='$username' OR email='$email'");
if(mysqli_num_rows($check) > 0){
    echo "<script>alert('Username/Email exists!'); window.location.href='signup.php'</script>";
    exit;
}
$hashed = password_hash($password, PASSWORD_DEFAULT);
$query = "INSERT INTO users (username, password, name, address, phone, email) VALUES ('$username','$hashed','$name','$address','$phone','$email')";
if(mysqli_query($connection, $query)){
    echo "<script>alert('Registration Success!'); window.location.href='login.php'</script>";
}else{
    echo "<script>alert('Error!'); window.location.href='signup.php'</script>";
}
?>
