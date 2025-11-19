<?php 

include('productdatabase.php');

try {
    $product_id = $_GET['archiveid'];
    
    // Insert product data from products table to archive table
    $insert_sql = "INSERT INTO archive (product_id, product_name, classification, stock, price) SELECT product_id, product_name, classification, stock, price FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($insert_sql);
    $stmt->execute([$product_id]);
    
    // Delete product data from products table
    $delete_sql = "DELETE FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->execute([$product_id]);
    
    header("location: admindashboard.php");
    exit();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>




