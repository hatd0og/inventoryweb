<?php
include('database.php');

try {
    $id = $_GET['unblockid'];
    
    // Insert user data from blocked table to user table
    $insert_sql = "INSERT INTO user (id, username, password, user_type) SELECT id, username, password, user_type FROM blocked WHERE id = :id";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    // Delete user data from blocked table
    $delete_sql = "DELETE FROM blocked WHERE id = :id";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    header("location: blockindex.php");
    exit();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
