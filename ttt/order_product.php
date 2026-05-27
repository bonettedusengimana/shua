<?php 
include "db_connect.php" ;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Product</title>
</head>
<body>
<form method="POST" action="process_order_product.php" >
<h1>Place Your Order</h1>

 <div class="order">
        <label for="cust_name">Customer Name:</label>
        <input type="text" name="cust_name" required><br><br>

        <label for="location">Location:</label>
        <input type="text" name="location" required><br><br>

        <label for="telephone">Phone Number:</label>
        <input type="number" name="telephone" required><br><br>    
        <button type="submit">Place Order</button>
    </div>

    
    <h1>Check Your Product</h1>
        <table border='1'>
            <tr>
                <td style="background-color:lightyellow;">Product Code</td>
                <td style="background-color:pink;">product name</td>
                <td style="background-color:lightgreen;">Product Quantity</td>
                <td style="background-color:violet;">Unity Price</td>
                <td style="background-color:lightblue;">Order Quantity</td>
            </tr>
            <?php
            $query= mysqli_query($conn,"SELECT * FROM product");
            while($row=mysqli_fetch_assoc($query)){
                echo "<tr>";
                echo "<td>". $row['productcode']. "</td>";
                echo "<td>". $row['productname']. "</td>";
                echo "<td>". $row['Product_quantity']. "</td>";
                echo "<td>". $row['unity_price']. "</td>";
                echo "<td>
                <input type ='number' name='order_quantities[". $row['productcode']."]' min='1' max='".$row['Product_quantity']."'value='1'</td>";   
            }
            ?>
        </table>
 <br><br>
 </form>
 
</body>
</html>