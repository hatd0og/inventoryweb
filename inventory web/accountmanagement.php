<?php 
// Including necessary files
include("database.php");

try {
    // Retrieving products from the database
    $sql = "SELECT * FROM user WHERE user_type = 'user'";
    $stmt = $conn->query($sql);
    $details = $conn->query("SELECT * FROM user WHERE id=1");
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
    <link rel="icon" type="image/png" href="profile.png">
    <link rel="stylesheet" href="bgtable.css">

     <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="dropdown">
            <button type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border:none">☰</button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenu2">
                <a href='charts.php' class="dropdown-item">Home</a>
                <a href='admindashboard.php' class="dropdown-item ">Inventory</a>
                <a href='accountmanagement.php' class="dropdown-item" type="button">Account Management</a>
                <a href='accountcreation.php' class="dropdown-item" type="button">Account Creation</a>
                <a href='logout.php' class="dropdown-item">Log out</a>
            </div>
        </div>
        <a class="navbar-brand text-light">Account Management</a>    
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0 ml-auto" method="post"><a href="blockindex.php" class="text-light" style="margin-right: 20px; font-size: 20px;"><i class="fa-solid fa-user-large-slash"></i></a>
                <button class="btn btn-light my-2 my-sm-0" name="search"><a href="accsearch.php" class="text-dark">Search</a></button>
            </form>
        </div>
    </nav>

    <div class="container mt-3">
                <?php while($row = $details->fetch(PDO::FETCH_ASSOC)) {
                    $username = $row['username'];
                    $password = $row['password'];
                ?>
                    <div class="profile-image-container mb-3"> <!-- Added container for profile image -->
                        <img src="profile.png" class="img-fluid rounded-circle" style="max-width: 150px;" alt="Profile Image"> <!-- Added 'rounded-circle' class for circular image -->
                    </div>
                    <h5 class="card-title mb-3">Admin Details</h5> <!-- Added 'mb-3' class for bottom margin -->
                    <p class="card-text">Username: <?php echo $username; ?></p>
                    <p class="card-text">Password: <?php echo $password; ?></p>
                <?php } ?>
    </div>

    <!-- Container for product listing -->
    <div class="container">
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
                                    <button class="btn btn-info" onclick="editacc(' . $id . ')">Edit</button>
                                    <button class="btn btn-danger" onclick="blockid(' . $id . ')">Block</button>
                                    <button class="btn btn-danger" onclick="deleteacc(' . $id . ')">Delete</button>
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
        function blockid(id) {
            window.location.href = 'block.php?blockid=' + id;
        }
        function deleteacc(id) {
        var confirmDelete = confirm("Are you sure you want to delete this account?");
        if (confirmDelete) {
            window.location.href = 'deleteacc.php?deleteacc=' + id;
        }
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
