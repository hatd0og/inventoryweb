<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="logInStyle.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://unpkg.com/scrollreveal"></script>
    <link rel="icon" href="logo.png" type="image/png"/>
    <title>Log in</title>
    <style>
        .reveal-content {
            visibility: hidden;
        }
    </style>
</head>
<body>

<nav>
   <a href="index.php">
        <img class="logo" src="logo.png" width="80px">
   </a>
</nav>

<section class="reveal-content">
    <div class="wrapper">

    <form id="loginForm">
        <h1>User Login</h1>
        <div class="input-box">
            <input type="text" name="username" id="username" placeholder="Username" required>
            <i class="fa-solid fa-user"></i>
        </div>
        <div class="input-box">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <i class="fa-solid fa-lock"></i>
        </div>

        <div class="remember-forgot">
            <label class="rmb">
                <input type="checkbox" name=""> Remember me
            </label>
            <a href="adminlogin.php">Log in as admin</a>
        </div>
        <button class="btn" type="submit">Login</button>
    </form>

    </div>
</section>

<script>
    ScrollReveal({
        reset: true,
        distance: '60px',
        duration: 2500,
        delay: 400
    });

    ScrollReveal().reveal('.logo', { delay: 700, origin: 'left' });
    ScrollReveal().reveal('.wrapper', { delay: 500, origin: 'bottom' });

    document.addEventListener("DOMContentLoaded", function(event) {
        document.querySelector('.reveal-content').style.visibility = 'visible';
    });

    document.getElementById("loginForm").addEventListener("submit", function(event) {
        event.preventDefault(); // Prevent the default form submission behavior
        
        var username = document.getElementById("username").value;
        var password = document.getElementById("password").value;

        var formData = new FormData();
        formData.append('username', username);
        formData.append('password', password);

        fetch('login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                window.location.href = 'userdashboard.php'; // Redirect if login successful
            } else {
                alert(data); // Display error message if login failed
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
</script>
</body>
</html>
