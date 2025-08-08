<?php

session_start();
include("dbconfig.php");
$post_id=$_REQUEST['post_id'];
if(isset($_SESSION['user'])){
$comment=$_POST['comment'];
$replyuser=$_SESSION['user'];
 $replydata="INSERT INTO replies (`reply_id`,`post_id`, `reply_user`, `content`, `date_time`) VALUES (NULL, $post_id, '$replyuser', '$comment', current_timestamp())";
 mysqli_query($conn,$replydata);
 $_SESSION['commentdone']="done";
 header("location:post_click.php?post_id=$post_id");
}
else {
    header("location:login.php");
}

?>