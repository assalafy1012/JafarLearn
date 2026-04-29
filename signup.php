<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<title>Sign Up</title>
<style>
body {font-family:Arial; background:#f2f2f2; text-align:center;}
.box {background:white; padding:20px; width:300px; margin:auto; margin-top:100px; border-radius:10px;}
input,button {width:90%; padding:10px; margin:10px;}
</style>
</head>
<body>

<div class="box">
<h2>Create Your Account</h2>

<form method="POST" action="signup2.php">
    <input type="text" name="firstname" placeholder="First Name" required>
    <input type="text" name="lastname" placeholder="Last Name" required>
    <button name="next">Next</button>
</form>

<p>Already have an account? <a href="login.php">Sign in</a></p>
</div>

</body>
</html>