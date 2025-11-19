<?php 
// Include necessary files
include("productdatabase.php");

// Retrieve products from the database
$sql = "SELECT * FROM products WHERE reports IS NOT NULL AND reports != ''";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Admin Dashboard</title>
    <style>
        .reports-column {
            max-height: 100px; /* Set the maximum height */
            overflow-y: auto; /* Enable vertical scrolling */
            word-wrap: break-word; /* Allow text to wrap within the cell */
        }
    </style>
</head>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a href="admindashboard.php" class="text-light" style="margin-right: 20px; font-size: 20px;"><i class="fa-solid fa-circle-arrow-left"></i></a>
        <a class="navbar-brand text-light" href="#">Reports</a>
        <div class="ml-auto"> <!-- Move search button to the right -->
            <form class="form-inline my-2 my-lg-0" method="post" action="usersearch.php">
                <button class="btn btn-light my-2 my-sm-0 text-dark" type="submit">Search</button>
            </form>
        </div>
    </nav>

    <!-- Container for product listing -->
    <div class="container my-5">
        <style>
            table {
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            }
        </style>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" style="text-align: left;">ID</th>
                    <th scope="col" style="text-align: center;">Product Name</th>
                    <th scope="col" style="text-align: center;">Classification</th>
                    <th scope="col" style="text-align: center;">Stocks</th>
                    <th scope="col" style="text-align: right;">Price</th>
                    <th scope="col" style="text-align: center;">Issues</th>
                    <th scope="col" style="text-align: center;">Commands</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($result) {
                    foreach($result as $row) {
                        $product_id = $row['product_id'];
                        $product_name = $row['product_name'];
                        $classification = $row['classification'];
                        $stock = $row['stock'];
                        $price = $row['price'];
                        $reports = $row['reports'];

                        // Split reports text into multiple lines if it exceeds a certain length
                        $max_length = 50; // Adjust as needed
                        if(strlen($reports) > $max_length) {
                            $reports_lines = str_split($reports, $max_length);
                            $reports_display = implode('<br>', $reports_lines);
                        } else {
                            $reports_display = $reports;
                        }
                        echo '<tr>
                                <th scope="row" style="text-align: left;">' . $product_id . '</th>
                                <td style="text-align: center;">' . $product_name . '</td>
                                <td style="text-align: center;">' . $classification . '</td>
                                <td style="text-align: center;">' . $stock .'</td>
                                <td style="text-align: right;">' . $price .'</td>
                                <td class="reports-column" style="text-align: center;">' . $reports_display .'</td>
                                <td style="text-align: center;">
                                    <a href="update.php?updateid=' . $product_id . '" class="btn btn-primary text-light">Update</a>
                                    <a href="resolve.php?resolveid=' . $product_id . '" class="btn btn-primary text-light">Resolve</a>
                                </td>
                            </tr>';
                    }
                } else {
                    echo "<tr><td colspan='7'>No existing reports.</td></tr>";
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
