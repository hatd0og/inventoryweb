<?php 

include("productdatabase.php");

$product_name = "";
$classification = "";
$stock = "";
$price = "";

if(isset($_POST['submitpro']))
{
    $product_name = $_POST['product_name'];
    $classification = $_POST['classification'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    try {
        $sql = "INSERT INTO products (product_name, classification, stock, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$product_name, $classification, $stock, $price]);
        echo "Successfully added product";
        header("location: admindashboard.php");
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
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

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Admin Dashboard</title>
</head>
<style>
    nav {
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }
</style>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a href="admindashboard.php" class="text-light" style="margin-right: 20px; font-size: 20px;"><i class="fa-solid fa-circle-arrow-left"></i></a>
    <a class="navbar-brand text-light" href="#">Add Item</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
</nav>
<div class="container my-5">
    <form method="post" id="addItemForm" onsubmit="return validateForm()">
        <div class="form-group">
            <label>Product Name</label>
            <input class="form-control" placeholder="Enter Product Name" name="product_name" id="product_name"
                   autocomplete="off">
        </div>
        <div class="form-group">
            <label>Classification</label>
            <input class="form-control" placeholder="Enter Classification" name="classification"
                   id="classification" autocomplete="off">
        </div>
        <div class="form-group">
            <label>Stock</label>
            <input class="form-control" placeholder="Enter Stock" name="stock" id="stock" autocomplete="off">
        </div>
        <div class="form-group">
            <label>Price</label>
            <input class="form-control" placeholder="Enter Price" name="price" id="price" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary" name="submitpro" style="float: right;">Submit</button>
    </form>
</div>

<script>
    function validateForm() {
        var productName = document.getElementById("product_name").value;
        var classification = document.getElementById("classification").value;
        var stock = document.getElementById("stock").value;
        var price = document.getElementById("price").value;

        if (productName === "" || classification === "" || stock === "" || price === "") {
            alert("Please fill in all fields.");
            return false;
        }

        if (isNaN(stock) || isNaN(price)) {
            alert("Stock and Price must be numeric values.");
            return false;
        }

        return true;
    }
</script>

</body>
</html>
