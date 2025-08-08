<?php

include("dbconfig.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Topic</title>
    <link rel="stylesheet" href="post_click14.css">
</head>
<body>
<div id="toastcomment" class="toastcomment" >Comment posted.</div>
<div id="toast" class="toast">
        <p>Do you want to delete this post?</p>
  <button id="yesButton">Yes</button>
  <button id="noButton">No</button>
    </div>
    <nav class="navbar grid">
        <h1 id="logo">ForumHub.com</h1>
        <ul>
            <li><a href="post_page.php">Posts</a></li>
            <li><a href="home.php">Home</a></li>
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
        <a href="post_page.php" id="back-btn">&lt; Go Back</a>
    </section>

    <section class="container">
        <div class="heading">
            <?php
            include('post_click_backend.php')
            ?>
        </div>
    </section>

    <section class="comment-container">
        <div class="title">
            <h2>Comments</h2>
            <hr>
        </div>
        <div class="add-comment">
           <form action="replies_backend.php" method="POST">      
                <input type="hidden" value="<?php echo $_REQUEST['post_id'] ?>" name="post_id">        
                <textarea id="textinput" placeholder="Enter Text" name="comment" required></textarea>
                <br>
                <button type="submit">Comment</button>
            </form>
        </div>
        <?php
        
            include('replies.php');
        
        ?>
    </section>
    
    <footer>
        <h4>Copyright 2023 Aditya Dev Chand & Ayush Sharma</h4>
       
    </footer>
    <script>
        // RESIZE TEXT AREA --DO NOT DELETE--
function textAreaAdjust(element) {
  element.style.height = "1px";
  element.style.height = (25+element.scrollHeight)+"px";
}
function goBack() {
            window.history.back();
        }
const deleteButton = document.getElementById('delete_image');
const toast = document.getElementById('toast');
const yesButton = document.getElementById('yesButton');
const noButton = document.getElementById('noButton');

deleteButton.addEventListener('click', function () {
  // Show the toast message
  toast.style.display = 'block';
  
  // Hide the toast message when the "Yes" or "No" button is clicked
  yesButton.addEventListener('click', function () {
    // Get the form element
    const deleteForm = document.getElementById('deleteForm');
    
    // Submit the form
    deleteForm.submit();
    
    // Hide the toast message
    toast.style.display = 'none';
    
    
  });

  noButton.addEventListener('click', function () {
    toast.style.display = 'none';
    // Perform the "No" action here if needed
});
});

    </script>
    <?php
if (isset($_SESSION['commentdone'])) {
    ?>
    <script>
    var toastcomment = document.getElementById('toastcomment');
    toastcomment.style.display = 'block';

    setTimeout(function () {
        toastcomment.style.display = 'none';
    }, 3000);
    </script>
    <?php

    unset($_SESSION['commentdone']);
}
?>
    <?php
if (isset($_SESSION['commentdeleted'])) {
    ?>
    <script>
    var toastcomment = document.getElementById('toastcomment');
    toastcomment.textContent = 'Comment deleted.';
    toastcomment.style.display = 'block';

    setTimeout(function () {
        toastcomment.style.display = 'none';
    }, 3000);
    </script>
    <?php

    unset($_SESSION['commentdeleted']);
}
?>
</body>
</html>