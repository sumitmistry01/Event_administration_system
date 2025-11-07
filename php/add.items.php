<?php
session_start();
include "db_connect.php";

$email = $_SESSION['email'];
$vid = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM users WHERE email='$email'"))['id'];

$pname = $_POST['pname'];
$price = $_POST['price'];
$image = $_POST['image'];

$q = "INSERT INTO products(vendor_id,name,price,image) VALUES('$vid','$pname','$price','$image')";
mysqli_query($conn,$q);

echo "<script>alert('Item Added!'); window.location='../vendor.html';</script>";
?>
