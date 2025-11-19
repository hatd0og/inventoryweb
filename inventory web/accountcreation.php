<!DOCTYPE html>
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
    <link rel="icon" type="image/png" href="profile.png">
    <link rel="stylesheet" href="bgtable.css">
    <title>Admin Dashboard</title>
</head>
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
        <a class="navbar-brand text-light">Account Creation</a>   
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h1 class="text-center">Create Account</h1>
                        <form class="form" action="createuser.php" method="post" onsubmit="return validateForm()">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" class="form-control" id="email" name="username">
                            </div>
                            <div class="form-group">
                                <label>User Type</label>
                                <input type="text" class="form-control" name="user_type">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" id="password" name="password">
                            </div>
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Create</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function validateForm() {
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirm_password").value;

            var pattern = /@invweb\.com$/;

            if (!pattern.test(email)) {
                alert("Email must end with '@invweb.com'");
                return false;
            }

            if (password !== confirmPassword) {
                alert("Password and Confirm Password must match");
                return false;
            }

            return true;
        }
    </script>
</body>
</html>