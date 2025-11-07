<?php
include("./db_connect.php");


$name  = $_POST['name'];
$email = $_POST['email'];
$pass  = $_POST['password'];
$role  = $_POST['role'];
$cat   = $_POST['category'];

$q = "INSERT INTO users(name,email,password,role) VALUES('$name','$email','$pass','$role')";
mysqli_query($conn, $q);

if($role == "vendor"){
    $id = mysqli_insert_id($conn);
    mysqli_query($conn,"INSERT INTO vendor_profile(vendor_id,category) VALUES('$id','$cat')");
}

echo "<script>alert('Account Created'); window.location='../login.html';</script>";
?>
