<?php 

include 'productdatabase.php';

	$name = $_POST['name'];
	$email = $_POST['email'];
	$message = $_POST['message'];

	$comm = $conn->prepare("INSERT INTO message (name,email,message) VALUES(:name,:email,:message)");
	$comm->bindParam(":name",$name,PDO::PARAM_STR);
	$comm->bindParam(":email",$email,PDO::PARAM_STR);
	$comm->bindParam(":message",$message,PDO::PARAM_STR);
	$comm->execute();

	header("Location: index.php");


 ?>