<?php 
include('productdatabase.php');

if(isset($_GET['deletemessageid'])) {
    $id = $_GET['deletemessageid'];
    
    try {
        // Sanitize input
        $id = filter_var($id, FILTER_SANITIZE_NUMBER_INT);
        
        // Delete message
        $delete_message_sql = "DELETE FROM message WHERE id = ?";
        $stmt = $conn->prepare($delete_message_sql);
        $stmt->execute([$id]);

        // Redirect after deletion
        header("Location: notifications.php");
        exit();
    } catch (PDOException $e) {
        // Log errors
        error_log("Error deleting message: " . $e->getMessage(), 0);
        echo "An error occurred while deleting the message.";
    }
} else {
    echo "Invalid request";
}
?>
