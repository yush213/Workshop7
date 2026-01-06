<?php
require "db.php";
session_start();

$student_id = $password = "";
$error ="";

if($_SERVER["REQUEST_METHOD"] == "POST"){
	$student_id = trim($_POST['student_id']);
	$password = trim($_POST['password']);

	if (empty($student_id) || empty($password)){
		$error = "Student ID and password are required";
	}else{

		$sql = "SELECT password_hash FROM students WHERE student_id = :student_id";
		$stmt = $pdo->prepare($sql);
		$stmt -> execute([':student_id' => $student_id]);

		$user = $stmt -> fetch(); 

		if ($user) {
			$stored_hash = $user['password_hash'];

			if(password_verify($password, $stored_hash)){
				

				$_SESSION['logged_in'] = true;

				header("Location: dashboard.php");
				exit;
			}else{
				$error = "Invalid password";
			}
		}else{
			$error = "Student not found";
		}
	}
}


?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Page</title>
	

</head>
<body>

 	<h2> Student Login </h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method = "POST">

	<label> Student ID: </label><br>
	<input type = "text" name ="student_id" ><br>
	


	<label> Password: </label> <br>
	<input type = "password" name="password" > <br>
	

	<button type = "submit"> Login </button>

</form>
</body>
</html>