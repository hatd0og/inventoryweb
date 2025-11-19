<?php  
    include_once 'database.php';

    if(isset($_POST['username']) && isset($_POST['password'])) { // Check if the username and password are sent
        $username = $_POST['username'];
        $password = $_POST['password'];

        $comm = $conn->prepare("SELECT * FROM user WHERE username = :username AND password = :password AND user_type = 'user'");
        $comm->bindParam(":username",$username,PDO::PARAM_STR);
        $comm->bindParam(":password",$password,PDO::PARAM_STR);
        $comm->execute();

        $row = $comm->fetch(PDO::FETCH_ASSOC);
        
        if ($row) { // If a row is returned, login successful
            echo "success";
        } else {
            echo "Invalid username or password"; // Login failed
        }
    } else {
        echo "Invalid request"; // No username or password sent
    }
?>
