<?php
// session_start();
include('dbconfig.php');
$post_id=$_GET['post_id'];

$replyretrieve="SELECT *FROM replies where post_id=$post_id";
$result=mysqli_query($conn,$replyretrieve);
$num = mysqli_num_rows($result);
while($replydata=mysqli_fetch_assoc($result)){

    if(isset($_SESSION['user']) && $_SESSION['user']==$replydata['reply_user']){
        echo'<div class="delete">
        <form action="deletecomment.php" method="POST">
        <input type="hidden" value="',$replydata['reply_id'],'" name="deletecomment">
        <input type="hidden" value="',$replydata['post_id'],'" name="_post_id">
       <input type="image" src="assets/delete.png" id="delete_image2">
       </form>
       </div>';
    }
    else{
 
    }

 echo'<div class="comment-box">';
 if (isset($_SESSION['user']) && $_SESSION['user'] == $replydata['reply_user']) {
    echo '<a href="myprofile.php"><h3>'. $replydata['reply_user'] .'</h3></a>';
} else {
    echo '<a href="otherprofile.php?user=' . $replydata['reply_user'] . '"><h3>'. $replydata['reply_user'] .'</h3></a>';
}

 echo'<p>'.$replydata['content'].'</p>
 </div>';
}
?>

 

