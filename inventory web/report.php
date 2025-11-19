<?php 
include('productdatabase.php');

$product_id = $_GET['updateid'];
$sql = "SELECT * FROM products WHERE product_id=:product_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    // Product doesn't exist, show a pop-up message
    echo "<script>alert('Product does not exist anymore!');</script>";
    // Redirect back to the user dashboard or any other appropriate page
    echo "<script>window.location.href='userdashboard.php';</script>";
    exit;
}

$product_name = $row['product_name'];
$classification = $row['classification'];
$stock = $row['stock'];
$price = $row['price'];

if(isset($_POST['submitrep'])) {
    // retrieve form data
    $reports = $_POST['reports'];

    $sql = "UPDATE products SET reports=:reports WHERE product_id = :product_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':reports', $reports, PDO::PARAM_STR);
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    
    if($stmt->execute()) {
        // Report successfully updated
        echo "<script>alert('Report updated successfully!');</script>";
        header("location: userdashboard.php");
        exit;
    } else {
        // Error occurred while updating report
        echo "<script>alert('Error updating report!');</script>";
        die("Error: " . implode(" ", $stmt->errorInfo()));
    }
}
?>


<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="menu.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="icon" href="logo.png" type="image/png"/>
    <link rel="stylesheet" href="bgtable.css">
    <title>User Dashboard</title>
    <style>
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Report Item</a>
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
            <input class="form-control" placeholder="Product Name" name="product_name" autocomplete="off"
                   value="<?php echo $product_name;?>" readonly>
        </div>
        <div class="form-group">
            <label>Classification</label>
            <input class="form-control" placeholder="Classification" name="classification" autocomplete="off"
                   value="<?php echo $classification;?>" readonly>
        </div>
        <div class="form-group">
            <label>Stock</label>
            <input class="form-control" placeholder="Stock" name="stock" autocomplete="off" value="<?php echo $stock;?>" readonly>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input class="form-control" placeholder="Price" name="price" autocomplete="off" value="<?php echo $price;?>" readonly>
        </div>
        <div class="form-group">
            <label>Specify the issue</label>
            <textarea class="form-control" name="reports" autocomplete="off"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" name="submitrep">Submit</button>
        <a href="userdashboard.php" class="btn btn-danger my-5 text-light" role="button">Back</a>
    </form>
</div>
</body>
</html>
