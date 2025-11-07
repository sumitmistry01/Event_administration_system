<?php
include "db_connect.php";

$membership = $_POST['membership'];
$action = $_POST['action']; // extend/cancel

if($action == "extend"){
    mysqli_query($conn,"UPDATE memberships SET end_date = DATE_ADD(end_date, INTERVAL 6 MONTH) WHERE membership_number='$membership'");
}
else if($action == "cancel"){
    mysqli_query($conn,"UPDATE memberships SET status='cancelled' WHERE membership_number='$membership'");
}

echo "<script>alert('Membership Updated'); window.location='../admin.html';</script>";
?>
