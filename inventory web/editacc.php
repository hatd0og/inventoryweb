<?php 
include('database.php');

if (isset($_GET['editacc'])) {
    $id = $_GET['editacc'];
    $sql = "SELECT * FROM user WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $username = $row['username'];
    $password = $row['password'];
    $user_type = $row['user_type'];

    if (isset($_POST['submit'])) {
        // retrieve form data
        $username = $_POST['username'];
        $password = $_POST['password'];
        $user_type = $_POST['user_type'];

        $sql = "UPDATE user SET username=:username, password=:password, user_type=:user_type WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT); // Binding id parameter
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':user_type', $user_type, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            header("location: accountmanagement.php");
            exit;
        } else {
            die("Error: " . $stmt->errorInfo()[2]);
        }
    }
}

if (isset($_GET['editblocked'])) {
    $id = $_GET['editblocked'];
    $sql = "SELECT * FROM blocked WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $username = $row['username'];
    $password = $row['password'];
    $user_type = $row['user_type'];

    if (isset($_POST['submit'])) {
        // retrieve form data
        $username = $_POST['username'];
        $password = $_POST['password'];
        $user_type = $_POST['user_type'];

        $sql = "UPDATE blocked SET username=:username, password=:password, user_type=:user_type WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT); // Binding id parameter
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':user_type', $user_type, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            header("location: blockindex.php");
            exit;
        } else {
            die("Error: " . $stmt->errorInfo()[2]);
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="icon" href="logo.png" type="image/png"/>
    <link rel="stylesheet" href="bgtable.css">
    <title>Admin Dashboard</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Update Item</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
</nav>
<div class="container my-5">
    <form method="post" onsubmit="return validateEmail()">
        <div class="form-group">
            <label>ID</label>
            <input class="form-control" name="id" autocomplete="off" value="<?php echo $id;?>" readonly>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input class="form-control" placeholder="Username" name="username" autocomplete="off"
                   value="<?php echo $username;?>" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input class="form-control" placeholder="Password" name="password" autocomplete="off"
                   value="<?php echo $password;?>" required>
        </div>
        <div class="form-group">
            <label>User Type</label>
            <input class="form-control" placeholder="User Type" name="user_type" autocomplete="off"
                   value="<?php echo $user_type;?>" readonly>
        </div>
        <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        <a href="accountmanagement.php" class="btn btn-danger">Back</a>
    </form>
</div>

<!-- JavaScript -->
<script>
    function validateEmail() {
        var username = document.getElementsByName("username")[0].value;
        var pattern = /@invweb\.com$/;
        if (!pattern.test(username)) {
            alert("Email must end with '@invweb.com'");
            return false;
        }
        return true;
    }
</script>
<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
