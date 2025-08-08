<?php
include("dbconfig.php");
// session_start();

$post_id=$_GET['post_id'];
$postretrieve="SELECT *FROM post where post_id=$post_id";
mysqli_query($conn,$postretrieve);
$postdata=mysqli_fetch_assoc(mysqli_query($conn,$postretrieve));
                
                if(isset($_SESSION['user']) && $_SESSION['user']==$postdata['user']){
                   echo'
                   <div class="delete">
                    <img src="assets/delete.png" alt="" id="delete_image">
                    </div>
                    <form id="deleteForm" action="delete.php" method="POST">
                    <input type="hidden" value="',$post_id,'" name="delete">
                    </form>';
                }
                 else{
                  
                }

echo'<h1 style="font-size:50px">',$postdata['title'],'</h1>
 <p>',$postdata['content'],'</p>';
// ~', $postdata['user'];
if (isset($_SESSION['user']) && $_SESSION['user'] == $postdata['user']) {
        echo '<a href="myprofile.php" style="font-size:20px">~', $postdata['user'], '</a>';
    } else {
        echo '<a href="otherprofile.php?user=' . $postdata['user'] . '"  style="font-size:20px">~' . $postdata['user'] . '</a>';
    }
?>