<?php 
// Including necessary files
include("database.php");

try {
    // Retrieving products from the database
    $sql = "SELECT * FROM blocked";
    $stmt = $conn->query($sql);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="icon" href="logo.png" type="image/png"/>
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="bgtable.css">


     <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a href="accountmanagement.php" class="text-light" style="margin-right: 20px; font-size: 20px;"><i class="fa-solid fa-circle-arrow-left"></i></a>
        <a class="navbar-brand text-light" href="#">Blocked Users</a>
        <div class="ml-auto"> <!-- Move search button to the right -->
            <form class="form-inline my-2 my-lg-0" method="post" action="usersearch.php">
                <button class="btn btn-light my-2 my-sm-0 text-dark" type="submit">Search</button>
            </form>
        </div>
    </nav>


    <!-- Container for product listing -->
    <div class="container">
        <style>
            table{
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
                margin-top: 50px;
            }
                .price {
                text-align: right;
            }
        </style>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" style="text-align: left;">ID</th>
                    <th scope="col" style="text-align: center;">Username</th>
                    <th scope="col" style="text-align: center;">Password</th>
                    <th scope="col" style="text-align: center;">User Type</th>
                    <th scope="col" style="text-align: center;">Commands</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    // Displaying products fetched from the database
                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $id = $row['id'];
                        $username = $row['username'];
                        $password = $row['password'];
                        $user_type = $row['user_type'];

                        echo '<tr>
                                <th scope="row" style="text-align: left;">' . $id . '</th>
                                <td style="text-align: center;">' . $username . '</td>
                                <td style="text-align: center;">' . $password . '</td>
                                <td style="text-align: center;">' . $user_type . '</td>
                                <td style="text-align: center;">
                                    <button class="btn btn-info" onclick="editblocked(' . $id . ')">Edit</button>
                                    <button class="btn btn-danger" onclick="unblockid(' . $id . ')">Unblock</button>
                                    <button class="btn btn-danger" onclick="deleteblocked(' . $id . ')">Delete</button>
                                </td>
                              </tr>'; 
                    }
                    if($stmt->rowCount() == 0) {
                        echo '<tr><td colspan="6">No existing users</td></tr>';
                    }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- JavaScript functions for handling actions -->
    <script>
        function unblockid(id) {
            window.location.href = 'unblock.php?unblockid=' + id;
        }
        function deleteblocked(id) {
        var confirmDelete = confirm("Are you sure you want to delete this account?");
        if (confirmDelete) {
            window.location.href = 'deleteacc.php?deleteblocked=' + id;
        }
        }
        function editblocked(id) {
            var confirmEdit = confirm("Are you sure you want to edit this account?");
            if (confirmEdit) {
                var username = "<?php echo $username; ?>";
                if (!username.endsWith("@invweb.com")) {
                    alert("Email must end with '@invweb.com'");
                } else {
                    window.location.href = 'editacc.php?editblocked=' + id;
                }
            }
        }
    </script>
</body>
</html>
