<?php
include("productdatabase.php");

if(isset($_GET['deleteid'])) {
    // Validate and sanitize input
    $product_id = intval($_GET['deleteid']);

    try {
        // Prepare the DELETE statement using a prepared statement
        $sql = "DELETE FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // Bind the product_id parameter
            $stmt->bindParam(1, $product_id, PDO::PARAM_INT);

            // Execute the statement
            $result = $stmt->execute();
            
            // Check if the deletion was successful
            if ($result) {
                // Redirect to admin dashboard
                header("location: admindashboard.php");
                exit; // Ensure script execution stops after redirection
            } else {
                echo "Error deleting product";
            }
        } else {
            echo "Error preparing statement";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

if (isset($_GET['deleteproduct'])) {
    // Validate and sanitize input
    $product_id = intval($_GET['deleteproduct']);

    // Prepare the DELETE statement using a prepared statement
    $sql = "DELETE FROM archive WHERE product_id = :product_id";
    try {
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        
        // Execute the statement
        if ($stmt->execute()) {
            // Redirect to admin dashboard
            header("location: archiveindex.php");
            exit; // Ensure script execution stops after redirection
        } else {
            die("Error executing deletion.");
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>
