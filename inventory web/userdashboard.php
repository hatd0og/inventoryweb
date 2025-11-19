<?php 
// Include necessary files
include("productdatabase.php");

// Retrieve products from the database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="icon" href="logo.png" type="image/png"/>
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="bgtable.css">
    <title>User Dashboard</title>
</head>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="dropdown">
            <button type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border:none">☰</button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenu2">
                <a href='loginindex.php'><button class="dropdown-item" type="button">Switch account</button></a>
                <a href='logout.php'><button class="dropdown-item" type="button">Log out</button></a>
            </div>
        </div>
        <a class="navbar-brand" href="#">Welcome User!</a>
        <div class="ml-auto"> <!-- Move search button to the right -->
            <form class="form-inline my-2 my-lg-0" method="post">
                <button class="btn btn-dark my-2 my-sm-0" type="submit"><a href="usersearch.php" class="text-light">Search</a></button>
            </form>
        </div>
    </nav>
    <div class="container mt-3">
            <div class="card">
                <div class="card-body text-center" style="background: linear-gradient(to left, rgba(255, 153, 102, 0.7), rgba(255, 94, 98, 0.7));"> <!-- Adjusted gradient colors with reduced opacity -->
                        <div class="profile-image-container mb-3"> <!-- Added container for profile image -->
                        <img src="profile.png" class="img-fluid rounded-circle" style="max-width: 150px;" alt="Profile Image"> <!-- Added 'rounded-circle' class for circular image -->
                        </div>
                    <h5 class="card-title mb-3">User</h5> <!-- Added 'mb-3' class for bottom margin -->
                </div>
            </div>
        </div>

    <!-- Container for product listing -->
    <div class="container my-5">
        <table class="table table-hover">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" style="text-align: left;">ID</th>
                    <th scope="col" style="text-align: center;">Product Name</th>
                    <th scope="col" style="text-align: center;">Classification</th>
                    <th scope="col" style="text-align: center;">Stocks</th>
                    <th scope="col" style="text-align: right;">Price</th>
                    <th scope="col" style="text-align: center;">Commands</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($result->rowCount() > 0) {
                    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $product_id = $row['product_id'];
                        $product_name = $row['product_name'];
                        $classification = $row['classification'];
                        $stock = $row['stock'];
                        $price = $row['price'];

                        echo '<tr>
                                <th scope="row" style="text-align: left;">' . $product_id . '</th>
                                <td style="text-align: center;">' . $product_name . '</td>
                                <td style="text-align: center;">' . $classification . '</td>
                                <td style="text-align: center;">' . $stock .'</td>
                                <td style="text-align: right;">' . $price .'</td>
                                <td style="text-align: center;">
                                    <button class="btn btn-warning"><a href="report.php?updateid=' . $product_id . '" class="text-light">Report</a></button>
                                </td style="text-align: center;">
                            </tr>';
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
        function handleAction() {
            // Your action for 'Action' item here
            console.log('Action clicked');
        }

        function handleAnotherAction() {
            // Your action for 'Another action' item here
            console.log('Another action clicked');
        }

        function handleSomethingElse() {
            // Your action for 'Something else here' item here
            console.log('Something else clicked');
        }
    </script>
</body>
</html>
