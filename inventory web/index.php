<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mainStyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
	<link rel="icon" href="logo.png" type="image/png"/>
	<script src="https://unpkg.com/scrollreveal"></script>
    <title>InventoryWeb</title>
</head>
<body>
    <nav>
        <input type="checkbox" id="check">
        <label for="check" class="checkbtn">
            <i class="fa fa-bars"></i>
        </label>
        <label class="name">InventoryWeb</label>
        <ul>
            <li><a class="active" href="#Home">Home</a></li>
            <li><a class="active" href="#About">About</a></li>
            <li><a class="active" href="#Services">Services</a></li>
            <li><a class="active" href="#Footer" id="contact-link">Contact us</a></li>
        </ul>
    </nav>

    <section class="home" id="Home">
	<div class="form_container">
		<i class="fa-solid fa-xmark form_close"></i>	
		<!-- login form -->
		<div class="form login_form">
			<form action="#">
				<h2>Login</h2>
				<div class="input_box">
					<input type="email" name="" placeholder="Enter your email" required>
					<i class="fas fa-user email"></i>
				</div>
				<div class="input_box">
					<input type="password" name="" placeholder="Enter your password" required>
					<i class=" fas fa-lock password"></i>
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
			<h5 class="hello">Hello there,</h5>
			<h1 class="welcome">Welcome to Inventory Web!</h1>
			<p class="tagline"> Seamless Inventory Solutions for Seamless Business Operations.
			</p>
			<a href="loginindex.php" class="btn">Log in</a>
		</div>
	</section>
</section>

<!-- ABOUT -->

<section class="about" id="About">
	<div class="container">
		<h3 class="section-title">About</h3>
		<div class="content">
			<div class="image">
				<img src="img1.jpg">
			</div>
			<div class="info">
				<h4 class="info-title">InventoryWeb</h4>
				<p>a web-based platform that provides all the necessary features for managing inventory, accessible through a web browser. </p>
			</div>
		</div>
	</div>
</section>

<!-- SERVICE -->

<section class="services" id="Services">
	<div class="container2">
		<div class="service">
			<h4 class="section-title">Our Services</h4>
			<div class="cards">
			<div class="card">
				<i class="fa-solid fa-boxes-stacked"></i>
				<h2>Inventory Tracking</h2>
				<p>The system offers accurate tracking of all inventory items, including their quantities, locations, and status.</p>
			</div>
			<div class="card">
				<i class="fa-solid fa-truck-ramp-box"></i>
				<h2>Real-Time Updates</h2>
				<p> Provides real-time updates on inventory levels, ensuring that users have access to the most current information.</p>
			</div>
			<div class="card">
				<i class="fa-solid fa-truck-moving"></i>
				<h2>Multi-Location Support</h2>
				<p>For businesses with multiple warehouses or locations, this system support managing inventory across different sites and provide visibility into inventory levels at each location.</p>
			</div>
	 	</div>
	</div>
</section>

<!-- Footer -->
<footer id="Footer">
<div class="container3">
	<div class="content3">
		<div class="left-side">
			<div class="address details">
				<i class="fa-solid fa-location-dot"></i>
				<div class="topic">Address</div>
				<div class="text-one">Pulilan, Bulacan</div>
				<div class="text-one">COLM Main Campus</div>
			</div>
			<div class="phone details">
				<i class="fa-solid fa-phone"></i>
				<div class="topic">Phone</div>
				<div class="text-one">+639123456789</div>
				<div class="text-one">+639987654321</div>
			</div>
			<div class="email details">
				<i class="fa-solid fa-envelope"></i>
				<div class="topic">Email</div>
				<div class="text-one">googleacc@gmail.com</div>
				<div class="text-one">googleacc@gmail.com</div>
			</div>
		</div>
		<div class="right-side">
			<div class="topic-text">Send us a message</div>
			<p>blahblah</p>

		<form action="message.php" method="post">
		    <div class="input-box">
		        <input type="text" name="name" placeholder="Enter your name">
		    </div>
		    <div class="input-box">
		        <input type="text" name="email" placeholder="Enter your email">
		    </div>
		    <div class="input-box message-box">
		        <textarea name="message"></textarea>
		    </div>
		    <div class="button2">
		        <input type="submit" value="Send Now">
		    </div>
		</form>

			
		</form>
	    </div>
		</div>
	</div>
</footer>


<!-- backend -->
<script>
	ScrollReveal({
		reset: true,
		distance: '60px',
		duration: 1500,
		delay: 400
	});

	ScrollReveal().reveal('.welcome, .section-title', { delay: 500, origin: 'left' });
     	ScrollReveal().reveal('.hello', { delay: 300, origin: 'right' });
   	ScrollReveal().reveal('.tagline', { delay: 600, origin: 'right' });
        ScrollReveal().reveal('.info', { delay: 600, origin: 'bottom' });
   	ScrollReveal().reveal('.btn', { delay: 700, origin: 'bottom' });
   	ScrollReveal().reveal('.about .image, .services image', { delay: 500, origin: 'top' });
   	ScrollReveal().reveal('.cards', { delay: 500, origin: 'right' });

   	ScrollReveal().reveal('.left-side', { delay: 500, origin: 'left' });
 	ScrollReveal().reveal('.right-side', { delay: 500, origin: 'right' });

</script>

<script>
        // JavaScript to handle smooth scrolling when clicking on "Contact us" link
        document.getElementById("contact-link").addEventListener("click", function(event) {
            event.preventDefault(); // Prevent default anchor behavior
            document.querySelector('#Footer').scrollIntoView({
                behavior: 'smooth'
            });
        });
    </script>

</body>
</html>
