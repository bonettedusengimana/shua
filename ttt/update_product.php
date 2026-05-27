<?php
include "admindashboard.php";
?>
<?php
$pcode= $_GET['productcode'];
include "db_connect.php"; 
$sql_command = mysqli_query($conn,"SELECT * FROM product where productcode='$pcode' ");
while($row=mysqli_fetch_assoc($sql_command)){
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <form action="update_product_backend.php" method="POST">
            <input type="hidden" name="productcode" value="<?php echo $row['productcode'];?>">

            <label for="">Product Name</label> <br>
            <input type="text" name="productname" value="<?php echo $row['productname'];?>"><br>
    
            <label for="">Product quantity</label> <br> 
            <input type="number" name="Product_quantity" value="<?php echo $row['Product_quantity'];?>"><br><br>
            
            <label for="">Unity_price</label> <br> 
            <input type="number" name="unity_price" value="<?php echo $row['unity_price'];?>"><br><br>
        <input type="submit" value="Update Product"> <br>

       
        </form>
    <?php } ?>
    </body>
    </html>