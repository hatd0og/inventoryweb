<?php 

include('productdatabase.php');

$product_id = $_GET['unarchiveid'];
$sql = "INSERT INTO products (product_id, product_name, classification, stock, price) SELECT product_id, product_name, classification, stock, price FROM archive WHERE product_id = :product_id";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':product_id', $product_id);
    
    if ($stmt->execute()) {
        $sql_delete = "DELETE FROM archive WHERE product_id = :product_id";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bindParam(':product_id', $product_id);
        
        if ($stmt_delete->execute()) {
            header("location: archiveindex.php");
            exit();
        } else {
            echo "Error deleting from archive table.";
        }
    } else {
        echo "Error inserting into products table.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>
