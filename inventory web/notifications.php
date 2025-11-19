<?php 
// Including necessary files
include("productdatabase.php");

try {
    $sql = "SELECT * FROM message";
    $stmt = $conn->query($sql);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a href="admindashboard.php" class="text-light" style="margin-right: 20px; font-size: 20px;"><i class="fa-solid fa-circle-arrow-left"></i></a>
        <a class="navbar-brand text-light">Messages</a>   
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0 ml-auto" method="post">
                <button class="btn btn-light my-2 my-sm-0" type="button"><a href="search.php" class="text-dark">Search</a></button>
            </form>
        </div>
    </nav>
    
    <div class="container">
        <style>
            table {
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
                margin-top: 50px;
            }
        </style>
        <div class="text-right">
        
        </div>
        <table class="table table-hover">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" style="text-align: left;">ID</th>
                    <th scope="col" style="text-align: left;">Name</th>
                    <th scope="col" style="text-align: left;">Email</th>
                    <th scope="col" style="text-align: left;">Message</th>
                    <th scope="col" style="text-align: center;">Commands</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    // Displaying messages fetched from the database
                    if($stmt && $stmt->rowCount() > 0) {
                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $id = htmlspecialchars($row['id']);
                            $name = htmlspecialchars($row['name']);
                            $email = htmlspecialchars($row['email']);
                            $message = htmlspecialchars($row['message']);

                            echo '<tr>
                                    <th scope="row" style="text-align: left;">' . $id . '</th>
                                    <td style="text-align: left;">' . $name . '</td>
                                    <td style="text-align: left;">' . $email . '</td>
                                    <td style="text-align: left;">' . $message . '</td>
                                    <td style="text-align: center;">
                                    <div>
                                        <button class="btn btn-danger" onclick="deletemessage(' . $id . ')">Delete</button>
                                    </div>
                                    </td>
                                  </tr>'; 
                        }
                    } else {
                        echo '<tr><td colspan="6">No messages found</td></tr>';
                    }
                ?>
            </tbody>
        </table>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function deletemessage(messageId) {
            if(confirm("Are you sure you want to delete this message?")) {
                window.location.href = 'deletemessage.php?deletemessageid=' + messageId;
            }
        }
    </script>
</body>
</html>
