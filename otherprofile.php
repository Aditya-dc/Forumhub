<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile Page</title>
    <link rel="stylesheet" href="otherprofile1.css">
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
    
    <section class="goback">
    <a onclick="goBack()" id="back-btn">&lt; Go Back</a>
</section>
    
<div class="whole-container">

    <div id="logout-message"></div>
    
    
    <section class="container">
        <div class="welcome">
            <h1>Profile</h1>
        </div>
        <div class="box">
            <img src="assets/profile.png" alt="">
            <?php
            $profileuser=$_REQUEST['user'];
            echo'<p id="username">',$profileuser,'</p>';
            ?>
            
            
        </div>
    </section>
    
   <section class="my-posts">
    <?php
        include("otherprofile_backend.php");
    ?>
    </section>
</div>
<script>    
function goBack() {
            window.history.back();
        }
    </script>

</body>
</html>