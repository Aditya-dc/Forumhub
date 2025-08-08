<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <nav class="navbar grid">
        <h1 id="logo">ForumHub.com</h1>
        <ul>
            <li><a href="home.php">Home</a></li>
           
        </ul>
    </nav>
    <section class="goback">
        <a href="login.php" id="back-btn">&lt; Go Back</a>
    </section>
    <div class="container">
        <h1>Create Account</h1>
        <?php    
         if(isset($_SESSION['username_fail'])){
         echo '<p style="color:#ff4d4d;">',$_SESSION['username_fail'],'</p>';

         unset($_SESSION['username_fail']);
         }
         ?>
         <?php
         if(isset($_SESSION['email_fail'])){
         echo '<p style="color:#ff4d4d;">',$_SESSION['email_fail'],'</p>';

         unset($_SESSION['email_fail']);
         }
         ?>
         <?php
         if(isset($_SESSION['password_fail'])){
         echo '<p style="color:#ff4d4d;">',$_SESSION['password_fail'],'</p>';

         unset($_SESSION['password_fail']);
         }
         ?>
        <form id="create-account-form" action="sign_up_backend.php" method="POST">
            <input type="email" id="email" placeholder="Email" name="email" required>
            <input type="text" id="name" placeholder="Name" name="username" pattern="[a-z]+" oninput="this.value = this.value.toLowerCase();" required>
            <input type="password" id="password" placeholder="Password" name="password" required>
            <input type="password" id="confirm-password" placeholder="Confirm Password" name="cpassword" required>
            <button type="submit">Create Account</button>
        </form>
        <p class="create-account">Already have an account? <a href="login.php" id="login-link">Login</a></p>
        <a href="profile.php" id="profile-btn">Profile</a>
        </div>


</body>
</html>