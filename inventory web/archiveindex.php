<?php 
// Including necessary files
include("productdatabase.php");

$result = null; // Initialize $result variable

try {
    // Retrieving products from the database
    $sql = "SELECT * FROM archive";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <style>
        table {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }
        .price {
            text-align: right;
        }
    </style>
    <title>Admin Dashboard</title>
</head>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a href="admindashboard.php" class="text-light" style="margin-right: 20px; font-size: 20px;"><i class="fa-solid fa-circle-arrow-left"></i></a>
        <a class="navbar-brand text-light" href="#">Archives</a>    
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0 ml-auto" method="post">
                <button class="btn btn-light my-2 my-sm-0" name="submit"><a href="search.php" class="text-dark">Search</a></button>
            </form>
        </div>
    </nav>

    <!-- Container for product listing -->
    <div class="container">
        <style>
            table {
                margin-top: 50px;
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
                    <th scope="col" style="text-align: center;">Commands</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result): ?>
                    <?php foreach($result as $row): ?>
                        <?php 
                            $product_id = htmlspecialchars($row['product_id']);
                            $product_name = htmlspecialchars($row['product_name']);
                            $classification = htmlspecialchars($row['classification']);
                            $stock = htmlspecialchars($row['stock']);
                            $price = htmlspecialchars($row['price']);
                        ?>
                        <tr>
                            <th scope="row" style="text-align: left;"><?php echo $product_id; ?></th>
                            <td style="text-align: center;"><?php echo $product_name; ?></td>
                            <td style="text-align: center;"><?php echo $classification; ?></td>
                            <td style="text-align: center;"><?php echo $stock; ?></td>
                            <td style="text-align: right;"><?php echo $price; ?></td>
                            <td style="text-align: center;">
                                <a href="unarchive.php?unarchiveid=<?php echo $product_id; ?>" class="btn btn-warning text-light">Unarchive</a>
                                <button class="btn btn-danger" onclick="deleteproduct(<?php echo $product_id; ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">No existing data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- JavaScript functions for handling actions -->
    <script>
        function deleteproduct(productid) {
        console.log("Deleting product with ID: " + productid); // Check if function is executed
        var confirmDelete = confirm("Are you sure you want to delete this product?");
        if (confirmDelete) {
            window.location.href = 'delete.php?deleteproduct=' + productid;
        }
    }
    </script>
</body>
</html>
