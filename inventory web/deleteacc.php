<?php 
include('database.php');

if(isset($_GET['deleteacc'])) {
    $id = $_GET['deleteacc'];
    
    try {
        // Sanitize input
        $id = filter_var($id, FILTER_SANITIZE_NUMBER_INT);
        
        // Select user details
        $select_sql = "SELECT id, username, password, user_type FROM user WHERE id = ?";
        $stmt = $conn->prepare($select_sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {         
            // Delete the user from the user table
            $delete_user_sql = "DELETE FROM user WHERE id = ?";
            $stmt_user = $conn->prepare($delete_user_sql);
            $stmt_user->execute([$id]);
            
            // Redirect after deletion
            header("Location: accountmanagement.php");
            exit();
        } else {
            echo "User not found";
        }
    } catch (PDOException $e) {
        // Log errors
        error_log("Error: " . $e->getMessage(), 0);
        // Provide user feedback
        echo "An error occurred. Please try again later.";
    }
} else {
    echo "Invalid request";
}
?>


<?php 
include('database.php');

if(isset($_GET['deleteblocked'])) {
    $id = $_GET['deleteblocked'];
    
    try {
        // Sanitize input
        $id = filter_var($id, FILTER_SANITIZE_NUMBER_INT);
        
        // Select user details
        $select_sql = "SELECT id, username, password, user_type FROM blocked WHERE id = ?";
        $stmt = $conn->prepare($select_sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {         
            // Delete the user from the user table
            $delete_user_sql = "DELETE FROM blocked WHERE id = ?";
            $stmt_user = $conn->prepare($delete_user_sql);
            $stmt_user->execute([$id]);
            
            // Redirect after deletion
            header("Location: blockindex.php");
            exit();
        } else {
            echo "User not found";
        }
    } catch (PDOException $e) {
        // Log errors
        error_log("Error: " . $e->getMessage(), 0);
        // Provide user feedback
        echo "An error occurred. Please try again later.";
    }
} else {
    echo "Invalid request";
}
?>
