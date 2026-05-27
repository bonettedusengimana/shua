<?php
// Database connection
include "db_connect.php";
 
//Get form data
$pcode= $_POST['pcode'];
$productname= $_POST['productname'];
$Product_quantity=$_POST['Product_quantity'];
$unity_price=$_POST['unity_price'];
//calculate total price
$total_price=$pquantity*$punitprice;

//update query

$sql_command = "UPDATE product SET productname='$productname',Product_quantity='$Product_quantity', 
unity_price='$unity_price',total_price='$total_price' WHERE productcode='$pcode' ";

if(mysqli_query($conn,$sql_command)){
    echo "<script>
    alert('Product updated succesful');
 window.location.href = 'view_product.php';
    </script>";
}else{
    echo"<script>
    alert('Failed to update product');
   window.location.href = 'view_product.php';
    </script>".$sql_command."<br>".$conn->error;
}
$conn->close();

