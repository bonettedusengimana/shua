<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view_product</title>
</head>
<body>
   <?php
   include "admindashboard.php";
   ?><br><br>
   <table border="2">
    <tr>
        <td>ProductCode</td>
        <td>ProductName</td>
        <td>Product Quantity</td>
        <td>Unity_price</td>
        <td>Total_price</td>
        <td colspan="2">Action</td>
        </tr>
        <?php
error_reporting(0);
include "db_connect.php";
$query= mysqli_query($conn,"SELECT * FROM product");
while($row=mysqli_fetch_assoc($query)){
    ?>
<tr>
<td><?php echo $row['productcode']?></td>
<td><?php echo $row['productname']?></td>
<td><?php echo $row['Product_quantity']?></td>
<td><?php echo $row['unity_price']?></td>
<td><?php echo $row['total_price']?></td>
<td><a href="update_product.php?productcode=<?php echo $row['productcode'];?>">Update</a></td>
<td><a href="delete_product.php?productcode=<?php echo $row['productcode'];?>">Delete</a></td>
</tr>
<?php
}?>


   </table>
</body>
</html>