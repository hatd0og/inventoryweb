<?php 
// Including necessary files
include("productdatabase.php");

try {
    // Retrieving products from the database
    $sql = "SELECT * FROM products";
    $stmt = $conn->query($sql);

    $sql_users = "SELECT * FROM user";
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
    <title>Admin Dashboard</title>

</head>
<body>
    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-blue">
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
        <a class="navbar-brand text-light">Inventory</a>   
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0 ml-auto" method="post">
                <a href="archiveindex.php" class="text-light"><i class="fa-solid fa-box-archive" style="margin-right: 20px; font-size: 20px;"></i></a>

                <a href="reports.php" class="text-light"><i class="fa-solid fa-triangle-exclamation" style="margin-right: 20px; font-size: 20px;"></i></a>

                 <a href="notifications.php" class="text-light" style="margin-right: 20px; font-size: 20px;"><i class="fa-solid fa-bell"></i></a>
                <button class="btn btn-light my-2 my-sm-0" type="button"><a href="search.php" class="text-dark">Search</a></button>
                    <div class="divider" style="border-left: 1px solid #4682b4; height: 2.5rem; margin-left: 1.5rem;"></div>

                    <a href="#" class="pfp-open" style="margin-left: 0.8rem;">
                        <i class="fa-solid fa-user" style=" font-size: 20px; color: #fff; margin-right:1.5rem;"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="#" class="pfp-close">
                                <i class="fa-solid fa-xmark" style=" font-size: 20px; color: #000;"></i>
                            </a>
                        </li>

                        <li class="profile"><img src="admin.png" height="200"></li>
                        <li class=" admin lheight">Admin</li>
                        <li class="lheight">BLAHBLAHBLAH</li>
                        <li class="lheight">BLAHBLAHBLAH</li>
                    </ul>
            </form>
        </div>
    </nav>

    <!-- Container for product listing -->
    <div class="container">
        <style>
            table {
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            }
             ul{
                background-color: #fff;
                position: fixed;
                z-index: 100;
                top: 0;
                right: 0;
                height: 100vh;
                margin: 0;
                list-style: none;
                min-width: 15%;
                text-align: right;
                transform: translateX(100%);
                transition: transform 0.5s ease-in-out;
            }

            ul{
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            }

            .profile{
                margin: 3.5rem 3.5rem 0rem 1rem;
                border: 1px dotted green;
            }

            .lheight{
                margin-top: 1rem;
                margin-bottom: 1rem;
                text-align: center;
                border: 1px dotted green;
                width: 85%;
            }

            .admin{
                font-weight: bold;
                font-size: 1.3em;
            }

            .fa-xmark{
                margin: 1rem;
            }

            .open{
                transform: translateX(0%);
            }

        </style>
        <table class="table table-hover" style="margin-top: 50px;">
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
                    // Displaying products fetched from the database
                    if($stmt && $stmt->rowCount() > 0) {
                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $product_id = htmlspecialchars($row['product_id']);
                            $product_name = htmlspecialchars($row['product_name']);
                            $classification = htmlspecialchars($row['classification']);
                            $stock = htmlspecialchars($row['stock']);
                            $price = htmlspecialchars($row['price']);

                            echo '<tr>
                                    <th scope="row" style="text-align: left;">' . $product_id . '</th>
                                    <td style="text-align: center;">' . $product_name . '</td>
                                    <td style="text-align: center;">' . $classification . '</td>
                                    <td style="text-align: center;">' . $stock . '</td>
                                    <td style="text-align: right;">' . $price . '</td>
                                    <td style="text-align: center;">
                                        <div>
                                            <button class="btn btn-primary" onclick="updateProduct(' . $product_id . ')">Update</button>
                                            <button class="btn btn-warning" onclick="archiveProduct(' . $product_id . ')">Archive</button>
                                            <button class="btn btn-danger" onclick="deleteProduct(' . $product_id . ')">Delete</button>
                                        </div>
                                    </td>
                                  </tr>'; 
                        }
                    } else {
                        echo '<tr><td colspan="6">No products found</td></tr>';
                    }
                ?>
            </tbody>
        </table>
        <button type="button" class="btn btn-success my-5" style="float: left;"><a href="create.php" class="text-light">Add item</a></button>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- JavaScript functions for handling actions -->
    <script>
        function updateProduct(productId) {
            window.location.href = 'update.php?updateid=' + productId;
        }

        function archiveProduct(productId) {
            window.location.href = 'archive.php?archiveid=' + productId;
        }

        function deleteProduct(productId) {
        var confirmDelete = confirm("Are you sure you want to delete this product?");
        if (confirmDelete) {
            window.location.href = 'delete.php?deleteid=' + productId;
        }
    }
    </script>

    <script>
        const pfp = document.querySelector('ul');
        const pfpBtn = document.querySelector('.pfp-open');
        const closeBtn = document.querySelector('.pfp-close');

        pfpBtn.addEventListener('click', () => {
            pfp.classList.add('open')
        })

         closeBtn.addEventListener('click', () => {
            pfp.classList.remove('open')
        })

    </script>
</body>
</html>
