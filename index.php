<!DOCTYPE html>
<html>
<head>
<title>DEMS Login</title>

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="login-body">

<div class="login-box">

<h2><i class="fas fa-shield-alt"></i> DEMS</h2>

<p style="font-size:12px; opacity:0.7;">
Ghana Police Service - Digital Evidence Management System
</p>

<form action="auth/login.php" method="POST">

<!-- SERVICE NUMBER -->
<div class="input-group">
<i class="fas fa-id-badge"></i>
<input type="text" name="service_number" placeholder="Service Number" required>
</div>

<!-- PASSWORD -->
<div class="input-group">
<i class="fas fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<!-- LOGIN BUTTON -->
<button type="submit">
<i class="fas fa-sign-in-alt"></i> Login
</button>

</form>

<!-- REGISTER LINK -->
<div class="register-link">
<p>Don't have an account?</p>
<a href="auth/register.php">
<i class="fas fa-user-plus"></i> Create Account
</a>
</div>

</div>

</body>
</html>