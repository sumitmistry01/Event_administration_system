<?php
session_start();
include "db_connect.php";

$email = $_POST['email'];
$pass  = $_POST['password'];
$role  = $_POST['role'];

$q = "SELECT * FROM users WHERE email='$email' AND password='$pass' AND role='$role'";
$res = mysqli_query($conn, $q);

if(mysqli_num_rows($res) == 1){
    $_SESSION['email'] = $email;
    $_SESSION['role']  = $role;
    
    if($role == "admin") header("Location: ../admin.html");
    if($role == "vendor") header("Location: ../vendor.html");
    if($role == "user") header("Location: ../user.html");
}
else{
    echo "<script>alert('Invalid Login'); window.location='../login.html';</script>";
}
?>
