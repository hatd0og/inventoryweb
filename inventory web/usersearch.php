<?php 

include("productdatabase.php");

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="icon" href="logo.png" type="image/png"/>
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="bgtable.css">
    <title>User Dashboard</title>
</head>
<style>
   nav{
       box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }
</style>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">Inventory Lookup</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
            </ul>
            <form class="form-inline my-2 my-lg-0" method="post">
                <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search" name="searchsub">
                <button class="btn btn-dark my-2 my-sm-0" name="submit" type="submit">Search</button>
            </form>
        </div>
    </nav>
    <div class="container">
        <a href="userdashboard.php" class="btn btn-danger my-5 text-light" role="button">Back</a>
        <style>
        table{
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
                    <th scope="col" style="text-align: center;">Commands</th>
                </tr>
            </thead>
            <tbody>
        <?php 
            if(isset($_POST['submit'])) 
            {
                $searchsub = $_POST['searchsub'];
                if (!empty($searchsub)) {
                    $sql = "SELECT * FROM products WHERE product_id LIKE '%$searchsub%' OR product_name LIKE '%$searchsub%' OR classification LIKE '%$searchsub%' OR stock LIKE '%$searchsub%' OR price LIKE '%$searchsub%'";
                    $result = $conn->query($sql);

                    if($result->rowCount() > 0) 
                    {
                        while($row = $result->fetch(PDO::FETCH_ASSOC)) 
                        {
                            echo '
                            <tr>
                                <th scope="row" style="text-align: left;">' . $row['product_id'] . '</th>
                                <td style="text-align: center;">' . $row['product_name'] . '</td>
                                <td style="text-align: center;">' . $row['classification'] . '</td>
                                <td style="text-align: center;">' . $row['stock'] . '</td>
                                <td style="text-align: right;">' . $row['price'] . '</td>
                                <td style="text-align: center;">
                                    <button class="btn btn-warning"><a href="" class="text-light">Report</a></button>
                                </td>
                            </tr>
                            ';
                        }
                    } 
                    else 
                    {
                        echo '<tr><td colspan="6"><h2 class="text-danger">No matching data</h2></td></tr>';
                    }
                }else{
                    echo '<tr><td colspan="6"><h2 class="text-danger">No input</h2></td></tr>';
                }
            }
        ?>
            </tbody>
        </table>
    </div>

</body>
</html>
