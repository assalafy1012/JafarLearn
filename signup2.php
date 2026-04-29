<?php
session_start();

// Save step 1 data
if (isset($_POST['next'])) {
    $_SESSION['firstname'] = $_POST['firstname'];
    $_SESSION['lastname'] = $_POST['lastname'];
}

// DATABASE
$conn = new mysqli("localhost", "root", "", "jafarlearn");

// FINAL REGISTER
if (isset($_POST['signup'])) {
    $firstname = $_SESSION['firstname'];
    $lastname = $_SESSION['lastname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (firstname, lastname, email, password)
                  VALUES ('$firstname','$lastname','$email','$password')");

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Complete Signup</title>
<style>
body {font-family:Arial; background:#f2f2f2; text-align:center;}
.box {background:white; padding:20px; width:300px; margin:auto; margin-top:100px; border-radius:10px;}
input,button {width:90%; padding:10px; margin:10px;}
</style>
</head>
<body>

<div class="box">
<h2>Finish Registration</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="signup">Sign Up</button>
</form>

</div>

</body>
</html>