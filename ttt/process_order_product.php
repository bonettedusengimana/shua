<?php
include "db_connect.php"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_quantities'])) {
    // Get customer information from the form
    $cust_name = $_POST['cust_name'];
    $location = $_POST['location'];
    $telephone = $_POST['telephone'];
    $order_date = date('Y-m-d H:i:s'); 
    
    $insert_order = "INSERT INTO `order` (order_date) VALUES ('$order_date')";
    if (mysqli_query($conn, $insert_order)) {
        // Get the last inserted order number
        $order_number = mysqli_insert_id($conn);

        // Loop through the selected products and quantities
        foreach ($_POST['order_quantities'] as $productcode => $quantity) {
            // Get product details from the "product" table
            $query = "SELECT * FROM product WHERE productcode = '$productcode'";
            $result = mysqli_query($conn, $query);
            $product = mysqli_fetch_assoc($result);

            // Check if there is enough stock for the ordered quantity
            if ($quantity <= $product['Product_quantity']) {
                // Reduce the product quantity by the ordered amount
                $new_quantity = $product['Product_quantity'] - $quantity;

                // Update the product's stock in the database
                $update_product = "UPDATE product SET Product_quantity = '$new_quantity' WHERE productcode = '$productcode'";
                mysqli_query($conn, $update_product);

                // Insert the order details into the customer table
                $insert_customer = "INSERT INTO customer (cust_name, location, telephone, product_code, order_number, quantity_ordered)
                                    VALUES ('$cust_name', '$location', '$telephone', '$productcode', '$order_number', '$quantity')";
                mysqli_query($conn, $insert_customer);
            } else {
                // If not enough stock, show an alert and stop processing the order for this product
                echo "<script>alert('Not enough stock for product: " . $product['productname'] . "');</script>";
            }
        }

        
        echo "<script>alert('Order placed successfully'); 
        window.location.href = 'view_product.php';</script>";
    } else {
        
        echo "<script>alert('Failed to place order'); 
        window.location.href = 'order_product.php';</script>";
    }
} else {
    echo "<script>alert('No order data received'); 
    window.location.href = 'order_product.php';</script>";
}

?>
