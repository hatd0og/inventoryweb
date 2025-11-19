<?php
include("productdatabase.php");

if(isset($_GET['resolveid'])) {
    try {
        // Validate and sanitize input
        $product_id = intval($_GET['resolveid']);

        // Prepare the UPDATE statement using a prepared statement
        $sql = "UPDATE products SET reports = NULL WHERE product_id = ?";
        $stmt = $conn->prepare($sql);

        // Bind the product_id parameter
        $stmt->bindParam(1, $product_id, PDO::PARAM_INT);

        // Execute the statement
        $result = $stmt->execute();

        // Check if the update was successful
        if ($result) {
            // Redirect to admin dashboard
            header("location: reports.php");
            exit; // Ensure script execution stops after redirection
        } else {
            die("Error: Unable to resolve report.");
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>
