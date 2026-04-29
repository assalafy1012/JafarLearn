<?php
session_start();
$conn = new mysqli("localhost", "root", "", "jafarlearn");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['firstname'];

        header("Location: jafarlearn.html");
        exit();
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body {font-family:Arial; background:#f2f2f2; text-align:center;}
.box {background:white; padding:20px; width:300px; margin:auto; margin-top:100px; border-radius:10px;}
input,button {width:90%; padding:10px; margin:10px;}
</style>
</head>
<body>

<div class="box">
<h2>Welcome Back</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Sign In</button>
</form>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<p>Don't have an account? <a href="signup.php">Sign up</a></p>
</div>

</body>
</html>