<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="mainStyle.css">
	<title>InventoryWeb</title>
	<link rel="stylesheet" type="text/css" href="https://unicons.iconsout.com/release/v4.0.0/css/line.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<link rel="icon" href="logo.png" type="image/png"/>
</head>
<body>
<header class="header">
	<nav class="nav">
		<!-- <img class="logo"src="logo.png" width="50px"> -->
		<a class="nav_logo">InventoryWeb</a>
		<ul class="nav_items">
			<li class="nav_item">
				<a class="nav_link nav_home" href="#Home">Home</a>
				<a class="nav_link" href="#About">About</a>
			</li>
		</ul>	
		<button class="button">Login</button>
	</nav>
</header>

<section class="home" id="Home">
	<div class="form_container">
		<i class="fa-solid fa-xmark form_close"></i>	
		<!-- login form -->
		<div class="form login_form">
			<form action="#", name="form",method="post">
				<h2>Login</h2>
				<div class="input_box">
					<input type="email" name="user" id="user" placeholder="Enter your email" required>
					<i class="fas fa-user email"></i>
				</div>
				<div class="input_box">
					<input type="password" name="pass" id="pass" placeholder="Enter your password" required>
					<i class=" fas fa-lock password"></i>
<!-- 					<i class=" fas fa-eye-slash pw_hide"></i> -->
				</div>
				<div class="option_field">
					<span class="checkbox">
						<input type="checkbox" name="" id="check">
						<label for="check">Remember me</label>
					</span>
					<a href="#" class="forgot_pw">Forgot password?</a>
				</div>

				<button class="button" id="form-open">Login</button>

				<div class="login_contact">
					<a href="#" id="contact">Contact Us</a>
				</div>
			</form>
		</div>
	</div>

	<section class="homee">
	<img class="background" src="">
	<div class="home-text">
		<h5>Hello there,</h5>
		<h1>Welcome to Inventory Web!</h1>
		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit,  sed do eiusmod tempor incididunt ut <br>labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation<br> ullamco laboris nisi ut aliquip ex ea commodo consequat.
		</p>
		<a href="#About" class="btn ">About Us</a>
	</div>
</section>

<section class="feature">
	<div class="feature-content">
		<div class="row">
			<div class="row-img">
				<img src="">
			</div>
		</div>
	</div>
</section>

</section>

<section class="about" id="About">
	<!-- <img class="background" src="">
	<div class="about-text">
		<h5>Hello there,</h5>
		<h1>Welcome to Inventory Web!</h1>
		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit,  sed do eiusmod tempor incididunt ut <br>labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation<br> ullamco laboris nisi ut aliquip ex ea commodo consequat.
		</p>
		<a href="" class="btn2">About Us</a>
	</div>
</section>

<section class="feature">
	<div class="feature-content">
		<div class="row">
			<div class="row-img">
				<img src="">
			</div>
		</div>
	</div> -->
</section>


</body>
</html>