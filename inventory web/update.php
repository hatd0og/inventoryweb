<?php 
include('productdatabase.php');

if (isset($_GET['updateid'])) {
    $product_id = $_GET['updateid'];
    $sql = "SELECT * FROM products WHERE product_id=:product_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $product_name = $row['product_name'];
    $classification = $row['classification'];
    $stock = $row['stock'];
    $price = $row['price'];

    if (isset($_POST['submit'])) {
        // retrieve form data
        $product_name = $_POST['product_name'];
        $classification = $_POST['classification'];
        $stock = $_POST['stock'];
        $price = $_POST['price'];

        $sql = "UPDATE products SET product_name=:product_name, classification=:classification, stock=:stock, price=:price WHERE product_id=:product_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':product_name', $product_name, PDO::PARAM_STR);
        $stmt->bindParam(':classification', $classification, PDO::PARAM_STR);
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $result = $stmt->execute();

        if ($result) {
            header("location: admindashboard.php");
            exit;
        } else {
            die("Error: " . $stmt->errorInfo()[2]);
        }
    }
}
?>

<!doctype html>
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
    <form method="post">
        <div class="form-group">
            <label>Product ID</label>
            <input class="form-control" name="product_id" autocomplete="off" value="<?php echo $product_id;?>" readonly>
        </div>
        <div class="form-group">
            <label>Product Name</label>
            <input class="form-control" placeholder="Enter Product Name" name="product_name" autocomplete="off"
                   value="<?php echo $product_name;?>" required>
        </div>
        <div class="form-group">
            <label>Classification</label>
            <input class="form-control" placeholder="Enter Classification" name="classification" autocomplete="off"
                   value="<?php echo $classification;?>" required>
        </div>
        <div class="form-group">
            <label>Stock</label>
            <input class="form-control" placeholder="Enter Stock" name="stock" autocomplete="off"
                   value="<?php echo $stock;?>" required>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input class="form-control" placeholder="Enter Price" name="price" autocomplete="off"
                   value="<?php echo $price;?>" required>
        </div>
        <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        <a href="admindashboard.php" class="btn btn-danger">Back</a>
    </form>
</div>
</body>
</html>
