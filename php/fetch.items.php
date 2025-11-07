
<?php
include "db_connect.php";
$vid = $_GET['vendor'];

$q = mysqli_query($conn,"SELECT * FROM products WHERE vendor_id='$vid'");
?>

<html>
<body>
<h3>Products</h3>
<table border="1" cellpadding="6">
<tr><th>Image</th><th>Name</th><th>Price</th></tr>

<?php while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><img src="<?php echo $r['image']; ?>" width="60"></td>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['price']; ?></td>
</tr>
<?php } ?>

</table>
<button onclick="history.back()">Back</button>
</body>
</html>
