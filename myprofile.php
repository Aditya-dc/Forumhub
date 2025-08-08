<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile Page</title>
    <link rel="stylesheet" href="profile_page4.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">

</head>
<body>

    <nav class="navbar grid">
       <h1 id="logo">ForumHub.com</h1>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="post_page.php">Posts</a></li>
            <?php
            if(!isset($_SESSION['user'])){
            echo'<li><a href="login.php" class="login-btn">Login</a></li>';
            }
            ?>
            <?php 
            if(isset($_SESSION['user'])){
            echo'<li ><a href="logout.php" class="login-btn">Logout</a></li>';}
            ?>
        </ul>
    </nav>
    
<div class="whole-container">

    <div id="logout-message"></div>
    
    
    <section class="container">
        <div class="welcome">
            <h1>Welcome to your profile</h1>
        </div>
        <div class="box">
            <img src="assets/profile.png" alt="">
            <?php
            if(!isset($_SESSION['user'])){
            echo'<p id="username">Guest</p>';
            }
            ?>
            <?php
            if(isset($_SESSION['user'])){
            echo'<p id="username">',$_SESSION['user'],'</p>';
            }
            ?>
            
        </div>
    </section>
    
   <section class="my-posts">
    <?php
        include("myposts.php");
    ?>
    </section>
</div>
  

</body>
</html>