<?php 
// Including necessary files
include("database.php");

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
    <link rel="icon" type="image/png" href="profile.png">
    <link rel="stylesheet" href="bgtable.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="dropdown">
            <button type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border:none">☰</button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenu2">
                <a href='admindashboard.php' class="dropdown-item">Home</a>
                <a href='accountmanagement.php' class="dropdown-item">Account Management</a>
                <a href='accountcreation.php' class="dropdown-item">Account Creation</a>
                <a href='logout.php' class="dropdown-item">Log out</a>
            </div>
        </div>
        <a class="navbar-brand text-light" href="#">Account Lookup</a>    
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0 ml-auto" method="post">
                <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search" name="searchacc">
                <button class="btn btn-dark my-2 my-sm-0" type="submit" name="submit">Search</button>
            </form>
        </div>
    </nav>


    <!-- Container for product listing -->
    <div class="container">
        <a href="accountmanagement.php" class="btn btn-danger my-5 text-light">Back</a>
        <style>
            table{
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            }
            .price {
                text-align: right;
            }
        </style>
        <table class="table table-hover">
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
                    if(isset($_POST['submit'])) {
                        $searchsub = $_POST['searchacc'];
                        if (!empty($searchsub)) {
                            $sql = "SELECT * FROM user WHERE id LIKE :search OR username LIKE :search OR password LIKE :search OR user_type LIKE :search";
                            $stmt = $conn->prepare($sql);
                            $stmt->bindValue(':search', '%' . $searchsub . '%');
                            $stmt->execute();
                            $result = $stmt->fetchAll();

                            if($result) {
                                if(count($result) > 0) {
                                    foreach($result as $row) 
                                    {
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
                                                    <button class="btn btn-info" onclick="editacc(' . $id . ')">Edit</button>
                                                    <button class="btn btn-danger" onclick="blockid(' . $id . ')">Block</button>
                                                    <button class="btn btn-danger" onclick="deleteacc(' . $id . ')">Delete</button>
                                                </td>
                                              </tr>'; 
                                    }

                                } else {
                                    echo '<tr><td colspan="6"><h2 class="text-danger">No matching data</h2></td></tr>';
                                }
                            }
                        } else {
                            echo '<tr><td colspan="6"><h2 class="text-danger">No input</h2></td></tr>';
                        }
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
        function blockid(id) {
            window.location.href = 'block.php?blockid=' + id;
        }
        function deleteacc(id) {
            window.location.href = 'deleteacc.php?deleteacc=' + id;
        }
        function editacc(id) {
        var confirmEdit = confirm("Are you sure you want to edit this account?");
        if (confirmEdit) {
            var username = "<?php echo $username; ?>";
            if (!username.endsWith("@invweb.com")) {
                alert("Email must end with '@invweb.com'");
            } else {
                window.location.href = 'editacc.php?editacc=' + id;
            }
        }
    }
    </script>
</body>
</html>
