<?php
include('dbconfig.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Page</title>
    <link rel="stylesheet" href="home7.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">

</head>
<body>

<div id="toast" class="toast">You have successfully logged in!</div>
    <nav class="navbar grid">
        <h1 id="logo">ForumHub.com</h1>
        <ul>
            <li><a href="post_page.php">Posts</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="myprofile.php">Profile</a></li>
            <?php
            if(!isset($_SESSION['user'])){
            echo'<li><a href="login.php" class="login-btn">Login</a></li>';
            }
            ?>
            <?php 
            if(isset($_SESSION['user'])){
            echo'<li ><a href="logout.php"  class="login-btn">Logout</a></li>';}
            ?>


        </ul>
    </nav>
    

    <section class="welcome grid">
        <h2>Welcome To <br>ForumHub.com</h2>
    </section>
    
    <section class="stats">
        <h3>Statistics Of Our Page</h3>

        <div class="stat-box grid">
            <div class="pin">
                <a href="post_page.php"><img src="assets/pin.png" alt="pin icon"></a>
                <h4>Posts</h4>
                <?php
                $postsql="SELECT* FROM post";
                mysqli_query($conn,$postsql);
                $postsum=mysqli_num_rows( mysqli_query($conn,$postsql));
                echo'<p class="count">',$postsum,'</p>';
                ?>
            </div>
            <div class="announce">    
                <img src="assets/profile-stat.png" alt="pin icon">
                <h4>Users</h4>
                <?php
                $home_user="SELECT *FROM accounts";
                $userresult=mysqli_query($conn,$home_user);
                $user_num=mysqli_num_rows($userresult);
                echo '<p class="count">',$user_num,'</p>';
                ?>  
            </div>
            <div class="convo">
                <img src="assets/convo.png" alt="convo icon">
                <h4>Replies</h4>
                <?php
                $replysql="SELECT* FROM replies";
                mysqli_query($conn,$replysql);
                $replysum=mysqli_num_rows( mysqli_query($conn,$replysql));
                echo'<p class="count">',$replysum,'</p>';
                ?>
            </div>
        </div>
    </section>

    <section class="posts">
        <h3>Top Posts</h3>

        <div class="post-grid">
        <?php
        include("dbconfig.php");

        $post="SELECT *FROM post ORDER BY post_id DESC";
        $result=mysqli_query($conn,$post);
        $num=mysqli_num_rows($result);
        $home_post=$num+3;
        while($home_post>$num){
            $content=mysqli_fetch_assoc($result);
            echo'<div class="post-box">
            <a href="post_click.php?post_id=' . $content['post_id'] . '">
            <img src="assets/profile.png" alt="">
            <h4>',$content['title'],'</h4>
            </a>
            </div>';
            $home_post--;
        }
        ?>
        </div>

        <div class="posts-btn">
            <a href="post_page.php" id="postbtn">Explore more</a>
        </div>
    </section>

    <?php
    if(!isset($_SESSION['user'])){
    echo'<section class="join">
        <div class="grad">
            <h2>Join our Forum</h2>
            <p class="leading">Are you passionate about engaging discussions and connecting with like-minded individuals? Join our vibrant forum website today and become a part of a thriving community. Share your thoughts, seek advice, and explore diverse topics spanning from technology to art, sports to science. With a user-friendly interface and dedicated moderators, our forum ensures a safe and welcoming space for all. Join us now and let your voice be heard!</p>
                
                    <div class="join-btn">
                    <a href="login.php" id="btn">Login</a></div>
                </div>
            </section>';
    }
    ?>
    <section class="news-cont grid">
    
    
      <div class="newsletter">
            <h2>Newsletter</h2>
            <p class="news-lead">Never miss a beat on our thriving forum website! Stay updated with engaging discussions, exciting events, and valuable insights by subscribing to our newsletter. Receive regular updates straight to your inbox, be the first to know about new topics, featured threads, and community announcements. Join our newsletter today and stay connected with our vibrant forum community. Dont miss out – subscribe now and be part of the conversation!</p>
            <form action="newsletter.php" method="POST" id="news-form">
                <input type="email" id="news-box" placeholder="email address" name="email">
                <br>
                <input type="submit" id="sub" name="send">
            </form>
        </div>

        <div class="contact-us grid" id="contact">
            <div class="socials">

                <a href=""><h3>Email</h3></a>
                <a href=""><h3>Instagram</h3></a>
                <a href=""><h3>Threads</h3></a>
                <a href=""><h3>Twitter</h3></a>
                <a href=""><h3>YouTube</h3></a>
            </div>
        </div>
    </section>

    <footer>
        <h4>Copyright 2023 Aditya Dev Chand & Ayush Sharma</h4>
    </footer>
    <script>
<?php
if (isset($_SESSION['success'])) {
  // Show the toast message
  echo "var toast = document.getElementById('toast');
  toast.textContent = 'You have successfully logged in!';
  toast.style.backgroundColor = '#28a745'; 
  toast.style.display = 'block';


  setTimeout(function () {
    toast.style.display = 'none';
  }, 3000);";
  unset($_SESSION['success']);
}
?>
<?php
if (isset($_SESSION['success2'])) {
  // Show the toast message
  echo "var toast = document.getElementById('toast');
  toast.textContent = 'Your account has been created!';
  toast.style.backgroundColor = '#28a745'; 
  toast.style.display = 'block';


  setTimeout(function () {
    toast.style.display = 'none';
  }, 3000);";
  unset($_SESSION['success2']);
}
?>
<?php
if (isset($_SESSION['logout'])) {
  // Show the toast message
  echo "var toast = document.getElementById('toast');
  toast.textContent = 'You have successfully logged out!';
  toast.style.backgroundColor = '#b23b3b'; 
  toast.style.display = 'block';


  setTimeout(function () {
    toast.style.display = 'none';
  }, 3000);";
  unset($_SESSION['logout']);
  session_destroy();
}
?>

   </script> 
</body>
</html>

