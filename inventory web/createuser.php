<?php  

	include 'database.php';

	$username = $_POST['username'];
	$user_type = $_POST['user_type'];
	$password = $_POST['password'];
	$confirm_password = $_POST['confirm_password'];

	if ($password != $confirm_password) {
		die("Password not match");
	}

	$comm = $conn->prepare("INSERT INTO user(username,user_type,password) VALUES(:username,:user_type,:password)");
	$comm->bindParam(":username",$username,PDO::PARAM_STR);
	$comm->bindParam(":user_type",$user_type,PDO::PARAM_STR);
	$comm->bindParam(":password",$password,PDO::PARAM_STR);
	$comm->execute();

	header("Location: accountmanagement.php");


?>