<?php  

// Database connection details
$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "inventory_db";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Display error message if connection fails
    echo "Could not connect to the database: " . $e->getMessage();
}
?>
