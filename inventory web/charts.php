<?php

include "productdatabase.php";

// Fetch product data
$sql = "SELECT * FROM products";
$stmt = $conn->query($sql);

$dataPoints = array(); // Initialize an empty array

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $product_name = htmlspecialchars($row['product_name']);
    $stock = htmlspecialchars($row['stock']);

    // Push data into dataPoints array
    array_push($dataPoints, array("label" => $product_name, "y" => $stock));
}

// Fetch category data
$categoryData = array();
$sqlCategory = "SELECT classification, COUNT(*) as count FROM products GROUP BY classification";
$stmtCategory = $conn->query($sqlCategory);

while($rowCategory = $stmtCategory->fetch(PDO::FETCH_ASSOC)) {
    $classification = htmlspecialchars($rowCategory['classification']);
    $count = htmlspecialchars($rowCategory['count']);
    array_push($categoryData, array("label" => $classification, "y" => $count));
}

$products_sql = "SELECT COUNT(*) as total_products FROM products"; // Updated SQL query to fetch count
$stmt_products = $conn->query($products_sql); // Execute the query
$total_products_row = $stmt_products->fetch(PDO::FETCH_ASSOC);
$total_products = $total_products_row['total_products'];

$notif_sql = "SELECT COUNT(*) as notif FROM message";
$notif = $conn->query($notif_sql);
$total_message_row = $notif->fetch(PDO::FETCH_ASSOC);
$notif = $total_message_row['notif'];


$report_sql = "SELECT COUNT(*) as report FROM products WHERE reports IS NOT NULL AND reports != ''";
$report_stmt = $conn->query($report_sql);
$total_report_row = $report_stmt->fetch(PDO::FETCH_ASSOC);
$total_reports = $total_report_row['report'];
?>

<!DOCTYPE HTML>
<html>
<head>  
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="icon" href="logo.png" type="image/png"/>
    <link rel="stylesheet" href="menu.css">
    <title>Admin Dashboard</title>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<style>
        body {
            background-color: #496989; /* Set background color for the entire page */}
    </style>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="dropdown">
            <button type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border:none">☰</button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenu2">
                <a href='charts.php' class="dropdown-item">Home</a>
                <a href='admindashboard.php' class="dropdown-item">Inventory</a>
                <a href='accountmanagement.php' class="dropdown-item" type="button">Account Management</a>
                <a href='accountcreation.php' class="dropdown-item" type="button">Account Creation</a>
                <a href='logout.php' class="dropdown-item">Log out</a>
            </div>
        </div>
        <a class="navbar-brand text-light">Home</a>   
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>
    <style>
        label{
            color: #000;
            background-color: #fff;
            text-align: center;
            border-radius: 8px;
            width: 250px;
            margin: 20px 10px 50px 15px;
            padding: 25px 25px 25px 20px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    height: 85px;
            

        }
        label i{
            font-size: 30px;
            margin-right: 23px;
            color: #3d59ab;
            transform: translateY(20%);
        }

        @media screen and (max-width: 900px){
            label{
                margin: 20px 15px 3px 25px; 
                width: 200px;
                padding: 15px 15px 15px 10px;
                height: 60px;
                font-size: 13px;
            }

            label i{
                font-size: 25px;
            }

            .chart-container{
                margin-top: 40px;
            }
        }

    </style>
    <label><i class="fa-solid fa-boxes-stacked"></i>Total products: <?php echo $total_products ?></label>
    <label><i class="fa-solid fa-bell"></i>Notifications: <?php echo $notif ?></label>
    <label class="l"><i class="fa-solid fa-circle-exclamation"></i></i>Anomalies: <?php echo $total_reports ?></label>
    <!-- Column Chart Container -->
    <div class="chart-container" style="margin-bottom: 100px;">
        <div id="columnChartContainer" style="height: 465px; width: 100%;"></div>
    </div>
    
    <!-- Pie Chart Container -->
    <div class="chart-container">
        <div id="pieChartContainer" style="height: 465px; width: 100%;"></div>
    </div>

    <script>
        window.onload = function () {
            // Column Chart
            var columnChart = new CanvasJS.Chart("columnChartContainer", {
                animationEnabled: true,
                exportEnabled: true,
                theme: "dark2",
                backgroundColor: "#496989",
                title:{
                    text: "Stock"
                },
                axisY:{
                    includeZero: true
                },
                data: [{
                    type: "column",
                    indexLabelFontColor: "#5A5757",
                    indexLabelPlacement: "outside",   
                    dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
                }]
            });
            columnChart.render();

            // Pie Chart
            var pieChart = new CanvasJS.Chart("pieChartContainer", {
                animationEnabled: true,
                exportEnabled: true,
                theme: "dark2",
                backgroundColor: "#496989",
                title:{
                    text: "Product Categories"
                },
                legend:{
                    cursor: "pointer",
                    itemclick: explodePie
                },
                data: [{
                    type: "pie",
                    showInLegend: true,
                    legendText: "{label}",
                    toolTipContent: "{label}: <strong>{y}</strong>",
                    indexLabel: "{label} - {y}",
                    dataPoints: <?php echo json_encode($categoryData, JSON_NUMERIC_CHECK); ?>
                }]
            });
            pieChart.render();

            function explodePie(e){
                if (typeof(e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded){
                    e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
                } else {
                    e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
                }
                e.pieChart.render();
            }
        }
    </script>
    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
