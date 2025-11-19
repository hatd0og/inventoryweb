<?php 
include('database.php');

if(isset($_GET['blockid'])) {
    $id = $_GET['blockid'];
    
    try {
        // Select user details
        $select_sql = "SELECT id, username, password, user_type FROM user WHERE id = ?";
        $stmt = $conn->prepare($select_sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            // Insert the user into the blocked table
            $insert_sql = "INSERT INTO blocked (id, username, password, user_type) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->execute([$row['id'], $row['username'], $row['password'], $row['user_type']]);
            
            // Delete the user from the user table
            $delete_sql = "DELETE FROM user WHERE id = ?";
            $stmt = $conn->prepare($delete_sql);
            $stmt->execute([$id]);
            
            header("location: accountmanagement.php");
            exit();
        } else {
            echo "User not found";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request";
}
?>
