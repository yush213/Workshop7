<?php
include "db.php";

$student_id = $name = $password = "";
$error = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
	$student_id = trim($_POST['student_id']);
	$name = trim($_POST['name']);
	$password = trim($_POST['password']);
	

	if(empty($student_id)){
		$error['student_id'] = "Student id is required";
	}

	if (empty($name)){
		$error['name'] = "Name is required";
	}elseif (!preg_match('/^[A-Za-z ]+$/', $name)){
		$error['name'] = "Name should contain only letters";
	}

	if(empty($password)){
		$error['password']= "Password is required";
	}elseif(strlen($password)<8){
		$error['password'] = "Password must contain atleast 8 letters";
	}elseif(!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)){
		$error["password"] = "Paaword must contain atleast 1 special character";
	}

	if (empty($error)){
		$password_hash = password_hash($password, PASSWORD_BCRYPT);
		$query = "INSERT INTO students (student_id, full_name, password_hash)
			VALUES (:student_id, :full_name, :password_hash)";

		     

		     $stmt = $pdo->prepare($query);

		     $stmt->execute([
		     	':student_id' => $student_id,
		        ':full_name' => $name,
		        ':password_hash' => $password_hash
		         ]);
			echo "<p style = 'color: green;'>Student registerd successfully!</p>";

			header("Location: login.php");
			exit;
		

}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title> </title>
</head>
<body>

<h2> Register new Student </h2>

<form method = "POST">

	<label> Student ID: </label><br>
	<input type = "text" name ="student_id" ><br>
	<div class = "error"><?php echo $error['student_id'] ?? "" ?></div>

	<label> Name: </label> <br>
	<input type = "text" name="name" > <br>
	<div class = "error"> <?php echo $error['name']?? ""?></div>

	<label> Password: </label> <br>
	<input type = "password" name="password" > <br>
	<div class = "error"> <?php echo $error['password'] ?? "" ?></div>

	<button type = "submit"> Register </button>

</form>

</body>
</html>