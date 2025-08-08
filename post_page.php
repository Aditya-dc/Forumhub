<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Posts | ForumHub</title>
    <link rel="stylesheet" href="post_page16.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    

</head>
<body>
<div id="toast" class="toast">Post deleted.</div>
<div id="toastpost" class="toast">Post created.</div>

    <nav class="navbar grid">
       <a href="home.php"><h1 id="logo">ForumHub.com</h1></a>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="myprofile.php">Profile</a></li>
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
    <a id="back-btn" onclick="goBack()">&lt; Back</a>
        <!-- <button onclick="goBack()">Go Back</button> -->

    </section>
    <section class="welcome">
        <h1>Explore Posts</h1>
    </section>
    <section class="search">
        <div class="icon"></div>
        <div class="input">
           <form action="?" method="GET">
               <input type="text" placeholder="Search" id="Mysearch" name="search">
            </form>
       </div>
       <!-- <span class="clear" onclick="document.getElementById('Mysearch').value = ''"></span> -->
        <!-- <img src="assets/searchicon.png" alt=""> -->
    </section>

    <section class="posts">
        <div class="post-container grid">
            
           
            <div class="forScript">
                <form id="enter-post" action="new_post.php" method="POST">
                    <label for="textinput">Create Post:</label>
                    <textarea id="textinput" required placeholder="Title" name="title" ></textarea>
                    <textarea id="textinput" required placeholder="Description" name="description" ></textarea>
                    <button type="submit" name="submit" >Submit</button>
                </form>
                <br>
            </div>
                <div class="box-container">
                <?php
                
                    include('post_page_backend.php');
                  ?>
                
                </div>
            
        </div>
    </section>

    <footer>
        <h4>Copyright 2023 Aditya Dev Chand & Ayush Sharma </h4>
    </footer>
 <script>

      // SEARCH BAR CLEARING SCRIPT DO NOT DELETE 
      const icon = document.querySelector('.icon');
    const search = document.querySelector('.search');
    icon.onclick = function(){
    search.classList.toggle('active')
}
    <?php
if (isset($_SESSION['postDeleted'])) {
  // Show the toast message
  echo "var toast = document.getElementById('toast');
  
   
  toast.style.display = 'block';


  setTimeout(function () {
    toast.style.display = 'none';
  }, 3000);";
  unset($_SESSION['postDeleted']);
}
?>
<?php
if (isset($_SESSION['newpost'])) {
  // Show the toast message
  echo "var toastpost = document.getElementById('toastpost');
  
   
  toastpost.style.display = 'block';


  setTimeout(function () {
    toastpost.style.display = 'none';
  }, 3000);";
  unset($_SESSION['newpost']);
}
?>
    </script>
    <script>    
function goBack() {
            window.history.back();
        }
    </script>

</body>
</html>
